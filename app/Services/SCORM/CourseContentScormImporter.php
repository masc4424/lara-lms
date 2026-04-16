<?php

namespace App\Services\SCORM;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CourseContentScormImporter
{
    public function import($subfolder, $courseContentId)
    {
        $use_s3 = checkMailConfiguration('enable_s3_configuration');
        $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
        $scorm_folder = 'scorm_packages';
        $extractPath = null;
        $tempPath = null;

        if ($use_s3 == 'y') {
            $tempPath = storage_path('app/temp_scorm_import/' . uniqid());
            File::makeDirectory($tempPath, 0755, true);

            $s3Files = Storage::disk('s3')->allFiles($aws_sub_bucket . '/' . $scorm_folder . '/' . $subfolder);

            foreach ($s3Files as $s3File) {
                $relativePath = str_replace(
                    $aws_sub_bucket . '/' . $scorm_folder . '/' . $subfolder . '/',
                    '',
                    $s3File
                );

                $localPath = $tempPath . '/' . $relativePath;
                File::ensureDirectoryExists(dirname($localPath));
                File::put($localPath, Storage::disk('s3')->get($s3File));
            }

            $extractPath = $tempPath;
        } else {
            $extractPath = public_path('lms_media/' . $scorm_folder . '/' . $subfolder);
        }

        if (!is_dir($extractPath)) {
            throw new \Exception("SCORM files not found in extracted directory.");
        }

        $this->validateExtractedPackage($extractPath);
        $this->patchScormPackageIfNeeded($extractPath);

        $manifestPath = $extractPath . '/imsmanifest.xml';
        if (!file_exists($manifestPath)) {
            throw new \Exception("imsmanifest.xml not found in SCORM package.");
        }

        $xml = simplexml_load_file($manifestPath);
        if ($xml === false) {
            throw new \Exception("Failed to parse imsmanifest.xml.");
        }

        $scormVersion = null;
        if (isset($xml->metadata->schemaversion)) {
            $scormVersion = (string) $xml->metadata->schemaversion;
        }

        $resources = [];
        $resourceFiles = [];

        foreach ($xml->resources->resource as $res) {
            $id = (string) $res['identifier'];
            $href = (string) $res['href'];
            $files = [];

            foreach ($res->file as $file) {
                $fileHref = (string) $file['href'];
                $files[] = $fileHref;
                $resourceFiles[] = $fileHref;
            }

            if ($href && !in_array($href, $resourceFiles)) {
                $resourceFiles[] = $href;
                $files[] = $href;
            }

            $resources[$id] = [
                'identifier' => $id,
                'href' => $href,
                'scormtype' => (string) ($res->attributes('adlcp', true)['scormType'] ?? null),
                'files' => $files,
            ];
        }

        $parseItems = function ($itemsNode, $resources) use (&$parseItems) {
            $items = [];

            foreach ($itemsNode->item as $item) {
                $id = (string) $item['identifier'];
                $title = (string) $item->title;
                $ref = (string) $item['identifierref'];

                $prereq = (string) $item->attributes('adlcp', true)['prerequisites'];
                $objectives = [];

                if (isset($item->objectives)) {
                    foreach ($item->objectives->objective as $obj) {
                        $objectives[] = [
                            'id' => (string) $obj['objectiveID'],
                            'satisfiedByMeasure' => (string) $obj['satisfiedByMeasure'],
                        ];
                    }
                }

                $parsedItem = [
                    'id' => $id,
                    'title' => $title,
                    'prerequisites' => $prereq ?: null,
                    'objectives' => $objectives ?: null,
                    'resource' => $ref && isset($resources[$ref]) ? $resources[$ref] : null,
                    'children' => $item->item ? $parseItems($item, $resources) : [],
                ];

                $items[] = $parsedItem;
            }

            return $items;
        };

        $parsedItems = [];
        $firstOrg = null;
        $firstLaunchUrl = null;

        foreach ($xml->organizations->organization as $org) {
            $orgId = (string) $org['identifier'];
            $orgTitle = (string) $org->title;
            $items = $parseItems($org, $resources);

            if ($firstOrg === null) {
                $firstOrg = [
                    'organizationId' => $orgId,
                    'title' => $orgTitle,
                    'items' => $items,
                ];

                $firstLaunchUrl = $this->findFirstLaunchUrl($items);
            }

            $parsedItems[] = [
                'organizationId' => $orgId,
                'title' => $orgTitle,
                'items' => $items,
            ];
        }

        if ($firstLaunchUrl) {
            $this->validateLaunchFileExists($extractPath, $firstLaunchUrl);
        }

        if ($firstOrg) {
            $this->insertItems($firstOrg['items'], null, $courseContentId);
        }

        // Uncomment if you want temp cleanup for S3 flow
        // if ($use_s3 == 'y' && $tempPath) {
        //     File::deleteDirectory($tempPath);
        // }

        return [
            'scormVersion' => $scormVersion,
            'organizationId' => $firstOrg ? $firstOrg['organizationId'] : null,
            'launchUrl' => $firstLaunchUrl,
            'organizations' => $parsedItems,
        ];
    }

    private function findFirstLaunchUrl($items)
    {
        foreach ($items as $item) {
            if ($item['resource'] && !empty($item['resource']['href'])) {
                return $item['resource']['href'];
            }

            if (!empty($item['children'])) {
                $childUrl = $this->findFirstLaunchUrl($item['children']);
                if ($childUrl) {
                    return $childUrl;
                }
            }
        }

        return null;
    }

    private function insertItems($items, $parentId, $courseContentId)
    {
        foreach ($items as $item) {
            $res = $item['resource'];
            $resourceId = null;
            $launchUrl = null;

            if ($res) {
                $resourceId = $res['identifier'] ?? null;
                $launchUrl = $res['href'] ?? null;
            }

            $scormItemId = DB::table('adm_tran_scorm_items')->insertGetId([
                'course_content_id' => $courseContentId,
                'item_id' => $item['id'],
                'title' => $item['title'],
                'prerequisites' => $item['prerequisites'],
                'objectives' => json_encode($item['objectives']),
                'resource_id' => $resourceId,
                'launch_url' => $launchUrl,
                'parent_id' => $parentId,
                'created_by' => Auth::user()->id,
                'created_at' => now(),
            ]);

            if (!empty($item['children'])) {
                $this->insertItems($item['children'], $scormItemId, $courseContentId);
            }
        }
    }

    protected function validateExtractedPackage(string $packagePath): void
    {
        if (!is_dir($packagePath)) {
            throw new \Exception("SCORM package folder not found: {$packagePath}");
        }

        $manifestPath = $packagePath . '/imsmanifest.xml';
        if (!file_exists($manifestPath)) {
            throw new \Exception("imsmanifest.xml not found in SCORM package.");
        }
    }

    protected function getLaunchFileFromManifest(string $packagePath): ?string
    {
        $manifestPath = $packagePath . '/imsmanifest.xml';

        $xml = simplexml_load_file($manifestPath);
        if (!$xml) {
            return null;
        }

        $namespaces = $xml->getNamespaces(true);
        if (isset($namespaces[''])) {
            $xml->registerXPathNamespace('ns', $namespaces['']);
        }

        $resource = $xml->xpath('//ns:resources/ns:resource[@href]');
        if (!$resource || !isset($resource[0])) {
            return null;
        }

        return (string) $resource[0]['href'];
    }

    protected function validateLaunchFileExists(string $packagePath, string $launchFile): void
    {
        $launchPath = $packagePath . '/' . ltrim($launchFile, '/');

        if (!file_exists($launchPath)) {
            throw new \Exception("Launch file not found: {$launchFile}");
        }
    }

    protected function matchesAsyncLoaderBug(string $html): bool
    {
        return
            str_contains($html, 'assets/js/project.js') &&
            str_contains($html, 'dist/runtime~main.bundle.js') &&
            str_contains($html, 'dist/vendors~main.chunk.js') &&
            str_contains($html, 'dist/main.chunk.js') &&
            str_contains($html, 'document.createElement("script")') &&
            str_contains($html, 'forEach((src) =>');
    }

    protected function patchScormPackageIfNeeded(string $packagePath): void
    {
        $indexFile = $packagePath . '/index.html';

        if (!file_exists($indexFile)) {
            \Log::info("SCORM patch skipped: index.html not found at {$packagePath}");
            return;
        }

        $html = file_get_contents($indexFile);
        if ($html === false || $html === '') {
            \Log::info("SCORM patch skipped: index.html unreadable at {$packagePath}");
            return;
        }

        if (!$this->matchesAsyncLoaderBug($html)) {
            \Log::info("SCORM patch skipped: async loader pattern not matched at {$packagePath}");
            return;
        }

        $requiredFiles = [
            $packagePath . '/assets/js/project.js',
            $packagePath . '/dist/runtime~main.bundle.js',
            $packagePath . '/dist/vendors~main.chunk.js',
            $packagePath . '/dist/main.chunk.js',
        ];

        foreach ($requiredFiles as $file) {
            if (!file_exists($file)) {
                \Log::warning("SCORM patch skipped: required file missing: {$file}");
                return;
            }
        }

        $backupFile = $packagePath . '/index.original.html';
        if (!file_exists($backupFile)) {
            copy($indexFile, $backupFile);
        }

        $replacement = <<<'JS'
const scripts = [
  "assets/js/project.js",
  "dist/runtime~main.bundle.js",
  "dist/vendors~main.chunk.js",
  "dist/main.chunk.js",
];

function loadScriptsSequentially(index = 0) {
  if (index >= scripts.length) return;

  const script = document.createElement("script");
  script.src = scripts[index];
  script.charset = "utf-8";
  script.onload = function () {
    loadScriptsSequentially(index + 1);
  };
  script.onerror = function () {
    console.error("Failed to load script:", scripts[index]);
  };

  document.body.appendChild(script);
}

const LoadContent = function () {
  loadScriptsSequentially();
};
JS;

        $pattern = '/const LoadContent = function \(\) \{.*?\};/s';
        $patchedHtml = preg_replace($pattern, $replacement, $html, 1);

        if (!$patchedHtml || $patchedHtml === $html) {
            \Log::warning("SCORM patch failed: pattern replace unsuccessful at {$packagePath}");
            return;
        }

        file_put_contents($indexFile, $patchedHtml);
        \Log::info("SCORM package patched successfully at {$packagePath}");
    }
}