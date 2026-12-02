<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetListResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dysmsapi\V20170525\Models\QueryRCSAssetListResponseBody\data\list_\auditStatusList;

class list_ extends Model
{
    /**
     * @var string
     */
    public $assetCode;

    /**
     * @var int
     */
    public $assetFileSize;

    /**
     * @var int
     */
    public $assetFileType;

    /**
     * @var string
     */
    public $assetFileUrl;

    /**
     * @var auditStatusList[]
     */
    public $auditStatusList;

    /**
     * @var int
     */
    public $expireStatus;

    /**
     * @var string
     */
    public $lastUsedDays;

    /**
     * @var string
     */
    public $signName;

    /**
     * @var string
     */
    public $thumbnailFileUrl;
    protected $_name = [
        'assetCode' => 'AssetCode',
        'assetFileSize' => 'AssetFileSize',
        'assetFileType' => 'AssetFileType',
        'assetFileUrl' => 'AssetFileUrl',
        'auditStatusList' => 'AuditStatusList',
        'expireStatus' => 'ExpireStatus',
        'lastUsedDays' => 'LastUsedDays',
        'signName' => 'SignName',
        'thumbnailFileUrl' => 'ThumbnailFileUrl',
    ];

    public function validate()
    {
        if (\is_array($this->auditStatusList)) {
            Model::validateArray($this->auditStatusList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetCode) {
            $res['AssetCode'] = $this->assetCode;
        }

        if (null !== $this->assetFileSize) {
            $res['AssetFileSize'] = $this->assetFileSize;
        }

        if (null !== $this->assetFileType) {
            $res['AssetFileType'] = $this->assetFileType;
        }

        if (null !== $this->assetFileUrl) {
            $res['AssetFileUrl'] = $this->assetFileUrl;
        }

        if (null !== $this->auditStatusList) {
            if (\is_array($this->auditStatusList)) {
                $res['AuditStatusList'] = [];
                $n1 = 0;
                foreach ($this->auditStatusList as $item1) {
                    $res['AuditStatusList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->expireStatus) {
            $res['ExpireStatus'] = $this->expireStatus;
        }

        if (null !== $this->lastUsedDays) {
            $res['LastUsedDays'] = $this->lastUsedDays;
        }

        if (null !== $this->signName) {
            $res['SignName'] = $this->signName;
        }

        if (null !== $this->thumbnailFileUrl) {
            $res['ThumbnailFileUrl'] = $this->thumbnailFileUrl;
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
        if (isset($map['AssetCode'])) {
            $model->assetCode = $map['AssetCode'];
        }

        if (isset($map['AssetFileSize'])) {
            $model->assetFileSize = $map['AssetFileSize'];
        }

        if (isset($map['AssetFileType'])) {
            $model->assetFileType = $map['AssetFileType'];
        }

        if (isset($map['AssetFileUrl'])) {
            $model->assetFileUrl = $map['AssetFileUrl'];
        }

        if (isset($map['AuditStatusList'])) {
            if (!empty($map['AuditStatusList'])) {
                $model->auditStatusList = [];
                $n1 = 0;
                foreach ($map['AuditStatusList'] as $item1) {
                    $model->auditStatusList[$n1] = auditStatusList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ExpireStatus'])) {
            $model->expireStatus = $map['ExpireStatus'];
        }

        if (isset($map['LastUsedDays'])) {
            $model->lastUsedDays = $map['LastUsedDays'];
        }

        if (isset($map['SignName'])) {
            $model->signName = $map['SignName'];
        }

        if (isset($map['ThumbnailFileUrl'])) {
            $model->thumbnailFileUrl = $map['ThumbnailFileUrl'];
        }

        return $model;
    }
}
