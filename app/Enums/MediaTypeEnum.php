<?php

namespace App\Enums;

enum MediaTypeEnum: string
{
    case Image = 'image';
    case Audio = 'audio';
    case Video = 'video';
    case Pdf = 'pdf';
    case Doc = 'doc';
    case Xls = 'xls';
    case Ppt = 'ppt';
    case Txt = 'txt';
    case File = 'file';
}
