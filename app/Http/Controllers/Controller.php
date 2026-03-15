<?php

namespace App\Http\Controllers;

abstract class Controller
{
    


protected function goDriveId($gdriveUrl)
    {
        if (strpos($gdriveUrl, 'http://drive.google.com/uc?id=') !== false) {
            $tmp = explode('=', $gdriveUrl, 2);
            return $tmp[1];
        }

        return false;
    }

    protected function uploadGoDrive($name, $folderParent, $folderChild = null, $withExt = true)
    {
        if (request()->hasFile($name)) {
            if (request()->file($name)->isValid()) {
                $gd = new \GoDrive();
                if ($withExt) {
                    $fileName = $_FILES[$name]['name'];
                } else {
                    $fileNameWithoutExt = explode(".", $_FILES[$name]['name']);
                    unset($fileNameWithoutExt[count($fileNameWithoutExt) - 1]);
                    $fileName = implode(".", $fileNameWithoutExt);
                }

                $folder = $gd->isDirectoryExists($folderParent);
                if (isset($folderChild))
                    $folder = $gd->isDirectoryExists($folderChild, $folder->getId());

                $parent = $folder->getId();
                $uploadedFile = $gd->uploadFile($_FILES[$name]['tmp_name'], $fileName, $parent, 'public');
                if (isset($uploadedFile->id)) {
                    return "http://drive.google.com/uc?id=" . $uploadedFile->id;
                }
            }
        }
        return false;
    }

    protected function uploadGoDriveOne($name, $subname, $folderParent, $folderChild = null, $withExt = true)
    {
        if (request()->hasFile($name)) {
            if (request()->file($name)[$subname]->isValid()) {
                $gd = new \GoDrive();
                if ($withExt) {
                    $fileName = $_FILES[$name]['name'][$subname];
                } else {
                    $fileNameWithoutExt = explode(".", $_FILES[$name]['name'][$subname]);
                    unset($fileNameWithoutExt[count($fileNameWithoutExt) - 1]);
                    $fileName = implode(".", $fileNameWithoutExt);
                }

                $folder = $gd->isDirectoryExists($folderParent);
                if (isset($folderChild))
                    $folder = $gd->isDirectoryExists($folderChild, $folder->getId());

                $parent = $folder->getId();
                $uploadedFile = $gd->uploadFile($_FILES[$name]['tmp_name'][$subname], $fileName, $parent, 'public');
                if (isset($uploadedFile->id)) {
                    return "http://drive.google.com/uc?id=" . $uploadedFile->id;
                }
            }
        }
        return false;
    }

    protected function deleteGoDrive($url)
    {
        $goId = $this->goDriveId($url);
        if ($goId) {
            try {
                $gd = new \GoDrive();
                $gd->removeFile($goId);
                return true;
            } catch (\Exception $ex) {
            }
        }
        return false;
    }
}
