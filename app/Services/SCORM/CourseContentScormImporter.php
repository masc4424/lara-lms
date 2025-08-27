<?php

namespace App\Services\SCORM;

use ZipArchive;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ImageHelper;
class CourseContentScormImporter
{
    // public function import($file, $subfolder, $courseContentId)
    // {
    //     // Get the extracted path from the existing extraction
    //     $extractPath = public_path('lms_media/course_content/' . $subfolder);
        
    //     if (!is_dir($extractPath)) {
    //         throw new \Exception("SCORM files not found in extracted directory.");
    //     }

    //     // Load imsmanifest.xml
    //     $manifestPath = $extractPath . '/imsmanifest.xml';
    //     if (!file_exists($manifestPath)) {
    //         throw new \Exception("imsmanifest.xml not found in SCORM package.");
    //     }

    //     $xml = simplexml_load_file($manifestPath);
    //     if ($xml === false) {
    //         throw new \Exception("Failed to parse imsmanifest.xml.");
    //     }

    //     // Extract SCORM version
    //     $scormVersion = null;
    //     if (isset($xml->metadata->schemaversion)) {
    //         $scormVersion = (string)$xml->metadata->schemaversion;
    //     }

    //     // Map resources
    //     $resources = [];
    //     $resourceFiles = [];
    //     foreach ($xml->resources->resource as $res) {
    //         $id = (string)$res['identifier'];
    //         $href = (string)$res['href'];
    //         $files = [];
    //         foreach ($res->file as $file) {
    //             $fileHref = (string)$file['href'];
    //             $files[] = $fileHref;
    //             $resourceFiles[] = $fileHref;
    //         }
    //         if ($href && !in_array($href, $resourceFiles)) {
    //             $resourceFiles[] = $href;
    //             $files[] = $href;
    //         }

    //         $resources[$id] = [
    //             'identifier' => $id,
    //             'href' => $href,
    //             'scormtype' => (string)$res->attributes('adlcp', true)['scormType'] ?? null,
    //             'files' => $files
    //         ];
    //     }

    //     // Recursive function to parse nested items
    //     $parseItems = function($itemsNode, $resources) use (&$parseItems) {
    //         $items = [];
    //         foreach ($itemsNode->item as $item) {
    //             $id = (string)$item['identifier'];
    //             $title = (string)$item->title;
    //             $ref = (string)$item['identifierref'];

    //             // Optional metadata
    //             $prereq = (string)$item->attributes('adlcp', true)['prerequisites'];
    //             $objectives = [];
    //             if (isset($item->objectives)) {
    //                 foreach ($item->objectives->objective as $obj) {
    //                     $objectives[] = [
    //                         'id' => (string)$obj['objectiveID'],
    //                         'satisfiedByMeasure' => (string)$obj['satisfiedByMeasure']
    //                     ];
    //                 }
    //             }

    //             $parsedItem = [
    //                 'id' => $id,
    //                 'title' => $title,
    //                 'prerequisites' => $prereq ?: null,
    //                 'objectives' => $objectives ?: null,
    //                 'resource' => $ref && isset($resources[$ref]) ? $resources[$ref] : null,
    //                 'children' => $item->item ? $parseItems($item, $resources) : []
    //             ];

    //             $items[] = $parsedItem;
    //         }
    //         return $items;
    //     };

    //     // Parse all organizations
    //     $parsedItems = [];
    //     $firstOrg = null;
    //     $firstLaunchUrl = null;
        
    //     foreach ($xml->organizations->organization as $org) {
    //         $orgId = (string)$org['identifier'];
    //         $orgTitle = (string)$org->title;
    //         $items = $parseItems($org, $resources);
            
    //         if ($firstOrg === null) {
    //             $firstOrg = [
    //                 'organizationId' => $orgId,
    //                 'title' => $orgTitle,
    //                 'items' => $items
    //             ];
                
    //             // Find first launch URL
    //             $firstLaunchUrl = $this->findFirstLaunchUrl($items);
    //         }
            
    //         $parsedItems[] = [
    //             'organizationId' => $orgId,
    //             'title' => $orgTitle,
    //             'items' => $items
    //         ];
    //     }

    //     // Insert SCORM items into database
    //     if ($firstOrg) {
    //         $this->insertItems($firstOrg['items'], null, $courseContentId);
    //     }

    //     return [
    //         'scormVersion' => $scormVersion,
    //         'organizationId' => $firstOrg ? $firstOrg['organizationId'] : null,
    //         'launchUrl' => $firstLaunchUrl,
    //         'organizations' => $parsedItems
    //     ];
    // }

    
//     public function import($file, $subfolder, $courseContentId)
// {
//     $extractPath = public_path('lms_media/scorm/' . $subfolder);
    
//     // Create the scorm directory if it doesn't exist
//     $scormDir = public_path('lms_media/scorm');
//     if (!is_dir($scormDir)) {
//         File::makeDirectory($scormDir, 0755, true);
//     }
    
//     if (!is_dir($extractPath)) {
//         throw new \Exception("SCORM files not found in extracted directory: " . $extractPath);
//     }

//     // Load imsmanifest.xml
//     $manifestPath = $extractPath . '/imsmanifest.xml';
//     if (!file_exists($manifestPath)) {
//         throw new \Exception("imsmanifest.xml not found in SCORM package: " . $manifestPath);
//     }

//     $xml = simplexml_load_file($manifestPath);
//     if ($xml === false) {
//         throw new \Exception("Failed to parse imsmanifest.xml.");
//     }

//     // Extract SCORM version
//     $scormVersion = null;
//     if (isset($xml->metadata->schemaversion)) {
//         $scormVersion = (string)$xml->metadata->schemaversion;
//     }

//     // Map resources
//     $resources = [];
//     $resourceFiles = [];
//     foreach ($xml->resources->resource as $res) {
//         $id = (string)$res['identifier'];
//         $href = (string)$res['href'];
//         $files = [];
//         foreach ($res->file as $fileNode) {
//             $fileHref = (string)$fileNode['href'];
//             $files[] = $fileHref;
//             $resourceFiles[] = $fileHref;
//         }
//         if ($href && !in_array($href, $resourceFiles)) {
//             $resourceFiles[] = $href;
//             $files[] = $href;
//         }

//         $resources[$id] = [
//             'identifier' => $id,
//             'href' => $href,
//             'scormtype' => (string)$res->attributes('adlcp', true)['scormType'] ?? null,
//             'files' => $files
//         ];
//     }

//     // Recursive function to parse nested items
//     $parseItems = function ($itemsNode, $resources) use (&$parseItems) {
//         $items = [];
//         foreach ($itemsNode->item as $item) {
//             $id = (string)$item['identifier'];
//             $title = (string)$item->title;
//             $ref = (string)$item['identifierref'];

//             // Optional metadata
//             $prereq = (string)$item->attributes('adlcp', true)['prerequisites'];
//             $objectives = [];
//             if (isset($item->objectives)) {
//                 foreach ($item->objectives->objective as $obj) {
//                     $objectives[] = [
//                         'id' => (string)$obj['objectiveID'],
//                         'satisfiedByMeasure' => (string)$obj['satisfiedByMeasure']
//                     ];
//                 }
//             }

//             $parsedItem = [
//                 'id' => $id,
//                 'title' => $title,
//                 'prerequisites' => $prereq ?: null,
//                 'objectives' => $objectives ?: null,
//                 'resource' => $ref && isset($resources[$ref]) ? $resources[$ref] : null,
//                 'children' => $item->item ? $parseItems($item, $resources) : []
//             ];

//             $items[] = $parsedItem;
//         }
//         return $items;
//     };

//     // Parse all organizations
//     $parsedItems = [];
//     $firstOrg = null;
//     $firstLaunchUrl = null;

//     foreach ($xml->organizations->organization as $org) {
//         $orgId = (string)$org['identifier'];
//         $orgTitle = (string)$org->title;
//         $items = $parseItems($org, $resources);

//         if ($firstOrg === null) {
//             $firstOrg = [
//                 'organizationId' => $orgId,
//                 'title' => $orgTitle,
//                 'items' => $items
//             ];

//             // Find first launch URL
//             $firstLaunchUrl = $this->findFirstLaunchUrl($items);
//         }

//         $parsedItems[] = [
//             'organizationId' => $orgId,
//             'title' => $orgTitle,
//             'items' => $items
//         ];
//     }

//     // Insert SCORM items into database if needed
//     if ($firstOrg) {
//         $this->insertItems($firstOrg['items'], null, $courseContentId);
//     }

//     // Clean up is handled by the helper function

//     return [
//         'scormVersion' => $scormVersion,
//         'organizationId' => $firstOrg ? $firstOrg['organizationId'] : null,
//         'launchUrl' => $firstLaunchUrl,
//         'organizations' => $parsedItems
//     ];
// }
 

// public function import($subfolder, $courseContentId)
// {
//     $use_s3 = checkMailConfiguration('enable_s3_configuration');
//     $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
//     $scorm_folder = 'scorm_packages';
//     $extractPath = null;
//     $tempPath = null;

//     if ($use_s3 == 'y') {
//         // Download SCORM files from S3 to local temporary folder
//         // $tempPath = storage_path('app/temp_scorm_import/' . uniqid());
//         // File::makeDirectory($tempPath, 0755, true);

//         // $s3Files = Storage::disk('s3')->allFiles($aws_sub_bucket . '/' . $scorm_folder . '/' . $subfolder);
//         // foreach ($s3Files as $s3File) {
//         //     $relativePath = str_replace($aws_sub_bucket . '/' . $scorm_folder . '/' . $subfolder . '/', '', $s3File);
//         //     $localPath = $tempPath . '/' . $relativePath;
//         //     File::ensureDirectoryExists(dirname($localPath));
//         //     Storage::disk('s3')->put($localPath, Storage::disk('s3')->get($s3File));
//         // }

//         // $extractPath = $tempPath;
//         $extractPath = ImageHelper::file_get_path( $scorm_folder . '/' . $subfolder);
//         //dd($extractPath);
//     } else {
//         // Use local SCORM folder directly
//         $extractPath = public_path('lms_media/' . $scorm_folder . '/' . $subfolder);
//     }

//     if ($use_s3 == 'y') {
//         if (!ImageHelper::file_exists_check($scorm_folder . '/' . $subfolder)) {
//             throw new \Exception("SCORM files not found in extracted directory on S3.");
//         }
//     } else {
//         if (!is_dir($extractPath)) {
//             throw new \Exception("SCORM files not found in extracted directory.");
//         }
//     }

//     $manifestPath = $extractPath . '/imsmanifest.xml';
//     if (!ImageHelper::file_exists_check(
//         $manifestPath)) {
//         throw new \Exception("imsmanifest.xml not found in SCORM package.");
//     }

//     $xml = simplexml_load_file($manifestPath);
//     if ($xml === false) {
//         throw new \Exception("Failed to parse imsmanifest.xml.");
//     }

//     $scormVersion = null;
//     if (isset($xml->metadata->schemaversion)) {
//         $scormVersion = (string)$xml->metadata->schemaversion;
//     }

//     $resources = [];
//     $resourceFiles = [];
//     foreach ($xml->resources->resource as $res) {
//         $id = (string)$res['identifier'];
//         $href = (string)$res['href'];
//         $files = [];
//         foreach ($res->file as $file) {
//             $fileHref = (string)$file['href'];
//             $files[] = $fileHref;
//             $resourceFiles[] = $fileHref;
//         }
//         if ($href && !in_array($href, $resourceFiles)) {
//             $resourceFiles[] = $href;
//             $files[] = $href;
//         }

//         $resources[$id] = [
//             'identifier' => $id,
//             'href' => $href,
//             'scormtype' => (string)$res->attributes('adlcp', true)['scormType'] ?? null,
//             'files' => $files
//         ];
//     }

//     $parseItems = function($itemsNode, $resources) use (&$parseItems) {
//         $items = [];
//         foreach ($itemsNode->item as $item) {
//             $id = (string)$item['identifier'];
//             $title = (string)$item->title;
//             $ref = (string)$item['identifierref'];

//             $prereq = (string)$item->attributes('adlcp', true)['prerequisites'];
//             $objectives = [];
//             if (isset($item->objectives)) {
//                 foreach ($item->objectives->objective as $obj) {
//                     $objectives[] = [
//                         'id' => (string)$obj['objectiveID'],
//                         'satisfiedByMeasure' => (string)$obj['satisfiedByMeasure']
//                     ];
//                 }
//             }

//             $parsedItem = [
//                 'id' => $id,
//                 'title' => $title,
//                 'prerequisites' => $prereq ?: null,
//                 'objectives' => $objectives ?: null,
//                 'resource' => $ref && isset($resources[$ref]) ? $resources[$ref] : null,
//                 'children' => $item->item ? $parseItems($item, $resources) : []
//             ];

//             $items[] = $parsedItem;
//         }
//         return $items;
//     };

//     $parsedItems = [];
//     $firstOrg = null;
//     $firstLaunchUrl = null;

//     foreach ($xml->organizations->organization as $org) {
//         $orgId = (string)$org['identifier'];
//         $orgTitle = (string)$org->title;
//         $items = $parseItems($org, $resources);

//         if ($firstOrg === null) {
//             $firstOrg = [
//                 'organizationId' => $orgId,
//                 'title' => $orgTitle,
//                 'items' => $items
//             ];

//             $firstLaunchUrl = $this->findFirstLaunchUrl($items);
//         }

//         $parsedItems[] = [
//             'organizationId' => $orgId,
//             'title' => $orgTitle,
//             'items' => $items
//         ];
//     }

//     if ($firstOrg) {
//         $this->insertItems($firstOrg['items'], null, $courseContentId);
//     }

//     if ($use_s3 == 'y' && $tempPath) {
//         File::deleteDirectory($tempPath);
//     }

//     return [
//         'scormVersion' => $scormVersion,
//         'organizationId' => $firstOrg ? $firstOrg['organizationId'] : null,
//         'launchUrl' => $firstLaunchUrl,
//         'organizations' => $parsedItems
//     ];
// }

public function import($subfolder, $courseContentId)
{
    $use_s3 = checkMailConfiguration('enable_s3_configuration');
    $aws_sub_bucket = checkMailConfiguration('s3_sub_bucket');
    $scorm_folder = 'scorm_packages';
    $extractPath = null;
    $tempPath = null;

    //if ($use_s3 == 'y') {
        // Download SCORM files from S3 to local temporary folder
        // $tempPath = storage_path('app/temp_scorm_import/' . uniqid());
        // File::makeDirectory($tempPath, 0755, true);

        // $s3Files = Storage::disk('s3')->allFiles($aws_sub_bucket . '/' . $scorm_folder . '/' . $subfolder);
        // foreach ($s3Files as $s3File) {
        //     $relativePath = str_replace($aws_sub_bucket . '/' . $scorm_folder . '/' . $subfolder . '/', '', $s3File);
        //     $localPath = $tempPath . '/' . $relativePath;
        //     File::ensureDirectoryExists(dirname($localPath));
        //     Storage::disk('s3')->put($localPath, Storage::disk('s3')->get($s3File));
        // }

        // $extractPath = $tempPath;
        //$extractPath = ImageHelper::file_get_path( $scorm_folder . '/' . $subfolder);
        //dd($extractPath);
    // } else {
    //     // Use local SCORM folder directly
    $extractPath = public_path('lms_media/' . $scorm_folder . '/' . $subfolder);
    //dd($extractPath);
    // }

    if (!is_dir($extractPath)) {
        throw new \Exception("SCORM files not found in extracted directory.");
    }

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
        $scormVersion = (string)$xml->metadata->schemaversion;
    }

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

    $parseItems = function($itemsNode, $resources) use (&$parseItems) {
        $items = [];
        foreach ($itemsNode->item as $item) {
            $id = (string)$item['identifier'];
            $title = (string)$item->title;
            $ref = (string)$item['identifierref'];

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

            $firstLaunchUrl = $this->findFirstLaunchUrl($items);
        }

        $parsedItems[] = [
            'organizationId' => $orgId,
            'title' => $orgTitle,
            'items' => $items
        ];
    }

    if ($firstOrg) {
        $this->insertItems($firstOrg['items'], null, $courseContentId);
    }

    // if ($use_s3 == 'y' && $tempPath) {
    //     File::deleteDirectory($tempPath);
    // }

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