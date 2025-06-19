<?php

namespace App\Services\SCORM;

use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;

class CourseContentScormImporter
{
    public function import($file, $subfolder, $courseContentId)
    {
        // Get the extracted path from the existing extraction
        $extractPath = public_path('lms_media/course_content/' . $subfolder);
        
        if (!is_dir($extractPath)) {
            throw new \Exception("SCORM files not found in extracted directory.");
        }

        // Load imsmanifest.xml
        $manifestPath = $extractPath . '/imsmanifest.xml';
        if (!file_exists($manifestPath)) {
            throw new \Exception("imsmanifest.xml not found in SCORM package.");
        }

        $xml = simplexml_load_file($manifestPath);
        if ($xml === false) {
            throw new \Exception("Failed to parse imsmanifest.xml.");
        }
        
        // $xml->registerXPathNamespace('adlcp', 'http://www.adlnet.org/xsd/adlcp_v1p3');
        // $xml->registerXPathNamespace('imsss', 'http://www.imsglobal.org/xsd/imsss');

        // Extract SCORM version
        $scormVersion = null;
        if (isset($xml->metadata->schemaversion)) {
            $scormVersion = (string)$xml->metadata->schemaversion;
        }

        // Map resources
        $resources = [];
        $resourceFiles = [];
        foreach ($xml->resources->resource as $res) {
            $id = (string)$res['identifier'];
            $href = (string)$res['href'];
            $files = [];
            foreach ($res->file as $file) {
                $fileHref = (string)$file['href'];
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
                'scormtype' => (string)$res->attributes('adlcp', true)['scormType'] ?? null,
                'files' => $files
            ];
        }

        // Recursive function to parse nested items
        $parseItems = function($itemsNode, $resources) use (&$parseItems) {
            $items = [];
            foreach ($itemsNode->item as $item) {
                $id = (string)$item['identifier'];
                $title = (string)$item->title;
                $ref = (string)$item['identifierref'];

                // Optional metadata
                $prereq = (string)$item->attributes('adlcp', true)['prerequisites'];
                $objectives = [];
                if (isset($item->objectives)) {
                    foreach ($item->objectives->objective as $obj) {
                        $objectives[] = [
                            'id' => (string)$obj['objectiveID'],
                            'satisfiedByMeasure' => (string)$obj['satisfiedByMeasure']
                        ];
                    }
                }

                $parsedItem = [
                    'id' => $id,
                    'title' => $title,
                    'prerequisites' => $prereq ?: null,
                    'objectives' => $objectives ?: null,
                    'resource' => $ref && isset($resources[$ref]) ? $resources[$ref] : null,
                    'children' => $item->item ? $parseItems($item, $resources) : []
                ];

                $items[] = $parsedItem;
            }
            return $items;
        };

        // Parse all organizations
        $parsedItems = [];
        $firstOrg = null;
        $firstLaunchUrl = null;
        
        foreach ($xml->organizations->organization as $org) {
            $orgId = (string)$org['identifier'];
            $orgTitle = (string)$org->title;
            $items = $parseItems($org, $resources);
            
            if ($firstOrg === null) {
                $firstOrg = [
                    'organizationId' => $orgId,
                    'title' => $orgTitle,
                    'items' => $items
                ];
                
                // Find first launch URL
                $firstLaunchUrl = $this->findFirstLaunchUrl($items);
            }
            
            $parsedItems[] = [
                'organizationId' => $orgId,
                'title' => $orgTitle,
                'items' => $items
            ];
        }

        // Insert SCORM items into database
        if ($firstOrg) {
            $this->insertItems($firstOrg['items'], null, $courseContentId);
        }

        return [
            'scormVersion' => $scormVersion,
            'organizationId' => $firstOrg ? $firstOrg['organizationId'] : null,
            'launchUrl' => $firstLaunchUrl,
            'organizations' => $parsedItems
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

            // Insert into adm_tran_scorm_items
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
                'created_at' => now()
            ]);

            // Recursively insert children
            if (!empty($item['children'])) {
                $this->insertItems($item['children'], $scormItemId, $courseContentId);
            }
        }
    }
}