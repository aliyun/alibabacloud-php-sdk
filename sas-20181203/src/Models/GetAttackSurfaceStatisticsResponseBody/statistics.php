<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody\statistics\assetInfo;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody\statistics\assetTypeCatalog;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody\statistics\pathInfo;
use AlibabaCloud\SDK\Sas\V20181203\Models\GetAttackSurfaceStatisticsResponseBody\statistics\statusInfo;

class statistics extends Model
{
    /**
     * @var assetInfo
     */
    public $assetInfo;

    /**
     * @var assetTypeCatalog
     */
    public $assetTypeCatalog;

    /**
     * @var int
     */
    public $count;

    /**
     * @var string
     */
    public $key;

    /**
     * @var pathInfo
     */
    public $pathInfo;

    /**
     * @var float
     */
    public $ratio;

    /**
     * @var string
     */
    public $scene;

    /**
     * @var statusInfo
     */
    public $statusInfo;
    protected $_name = [
        'assetInfo' => 'AssetInfo',
        'assetTypeCatalog' => 'AssetTypeCatalog',
        'count' => 'Count',
        'key' => 'Key',
        'pathInfo' => 'PathInfo',
        'ratio' => 'Ratio',
        'scene' => 'Scene',
        'statusInfo' => 'StatusInfo',
    ];

    public function validate()
    {
        if (null !== $this->assetInfo) {
            $this->assetInfo->validate();
        }
        if (null !== $this->assetTypeCatalog) {
            $this->assetTypeCatalog->validate();
        }
        if (null !== $this->pathInfo) {
            $this->pathInfo->validate();
        }
        if (null !== $this->statusInfo) {
            $this->statusInfo->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetInfo) {
            $res['AssetInfo'] = null !== $this->assetInfo ? $this->assetInfo->toArray($noStream) : $this->assetInfo;
        }

        if (null !== $this->assetTypeCatalog) {
            $res['AssetTypeCatalog'] = null !== $this->assetTypeCatalog ? $this->assetTypeCatalog->toArray($noStream) : $this->assetTypeCatalog;
        }

        if (null !== $this->count) {
            $res['Count'] = $this->count;
        }

        if (null !== $this->key) {
            $res['Key'] = $this->key;
        }

        if (null !== $this->pathInfo) {
            $res['PathInfo'] = null !== $this->pathInfo ? $this->pathInfo->toArray($noStream) : $this->pathInfo;
        }

        if (null !== $this->ratio) {
            $res['Ratio'] = $this->ratio;
        }

        if (null !== $this->scene) {
            $res['Scene'] = $this->scene;
        }

        if (null !== $this->statusInfo) {
            $res['StatusInfo'] = null !== $this->statusInfo ? $this->statusInfo->toArray($noStream) : $this->statusInfo;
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
        if (isset($map['AssetInfo'])) {
            $model->assetInfo = assetInfo::fromMap($map['AssetInfo']);
        }

        if (isset($map['AssetTypeCatalog'])) {
            $model->assetTypeCatalog = assetTypeCatalog::fromMap($map['AssetTypeCatalog']);
        }

        if (isset($map['Count'])) {
            $model->count = $map['Count'];
        }

        if (isset($map['Key'])) {
            $model->key = $map['Key'];
        }

        if (isset($map['PathInfo'])) {
            $model->pathInfo = pathInfo::fromMap($map['PathInfo']);
        }

        if (isset($map['Ratio'])) {
            $model->ratio = $map['Ratio'];
        }

        if (isset($map['Scene'])) {
            $model->scene = $map['Scene'];
        }

        if (isset($map['StatusInfo'])) {
            $model->statusInfo = statusInfo::fromMap($map['StatusInfo']);
        }

        return $model;
    }
}
