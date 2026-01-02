<?php
//FOR GLOBAL FUNCTIONS


// Generate Filename
function fileName($ext, $prefix = "img_")
{
    return $prefix . now()->format('dmYHisv') . rand(100000, 999999) . '.' . $ext;
}

// Upload File
function uploadFile($file,$path,$prefix = "img_")
{
    $fileName = fileName($file->getClientOriginalExtension(),$prefix);
    $file->move(public_path($path), $fileName);
    return $fileName;
}
