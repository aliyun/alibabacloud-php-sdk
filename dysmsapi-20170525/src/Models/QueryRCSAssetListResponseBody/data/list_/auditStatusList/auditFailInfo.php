<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetListResponseBody\data\list_\auditStatusList;

use AlibabaCloud\Dara\Model;

class auditFailInfo extends Model
{
    /**
     * @var string
     */
    public $assetFileAuditFailReason;

    /**
     * @var string
     */
    public $thumbnailFileAuditFailReason;
    protected $_name = [
        'assetFileAuditFailReason' => 'AssetFileAuditFailReason',
        'thumbnailFileAuditFailReason' => 'ThumbnailFileAuditFailReason',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetFileAuditFailReason) {
            $res['AssetFileAuditFailReason'] = $this->assetFileAuditFailReason;
        }

        if (null !== $this->thumbnailFileAuditFailReason) {
            $res['ThumbnailFileAuditFailReason'] = $this->thumbnailFileAuditFailReason;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['AssetFileAuditFailReason'])) {
            $model->assetFileAuditFailReason = $map['AssetFileAuditFailReason'];
        }

        if (isset($map['ThumbnailFileAuditFailReason'])) {
            $model->thumbnailFileAuditFailReason = $map['ThumbnailFileAuditFailReason'];
        }

        return $model;
    }
}
