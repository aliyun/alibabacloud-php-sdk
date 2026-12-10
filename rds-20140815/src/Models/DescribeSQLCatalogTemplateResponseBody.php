<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Rds\V20140815\Models\DescribeSQLCatalogTemplateResponseBody\template;

class DescribeSQLCatalogTemplateResponseBody extends Model
{
    /**
     * @var int
     */
    public $generation;

    /**
     * @var string
     */
    public $latestSourceCompleteThrough;

    /**
     * @var string
     */
    public $latestSourceSnapshotId;

    /**
     * @var string
     */
    public $normalizerVersion;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var template
     */
    public $template;
    protected $_name = [
        'generation' => 'Generation',
        'latestSourceCompleteThrough' => 'LatestSourceCompleteThrough',
        'latestSourceSnapshotId' => 'LatestSourceSnapshotId',
        'normalizerVersion' => 'NormalizerVersion',
        'requestId' => 'RequestId',
        'template' => 'Template',
    ];

    public function validate()
    {
        if (null !== $this->template) {
            $this->template->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->generation) {
            $res['Generation'] = $this->generation;
        }

        if (null !== $this->latestSourceCompleteThrough) {
            $res['LatestSourceCompleteThrough'] = $this->latestSourceCompleteThrough;
        }

        if (null !== $this->latestSourceSnapshotId) {
            $res['LatestSourceSnapshotId'] = $this->latestSourceSnapshotId;
        }

        if (null !== $this->normalizerVersion) {
            $res['NormalizerVersion'] = $this->normalizerVersion;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->template) {
            $res['Template'] = null !== $this->template ? $this->template->toArray($noStream) : $this->template;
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
        if (isset($map['Generation'])) {
            $model->generation = $map['Generation'];
        }

        if (isset($map['LatestSourceCompleteThrough'])) {
            $model->latestSourceCompleteThrough = $map['LatestSourceCompleteThrough'];
        }

        if (isset($map['LatestSourceSnapshotId'])) {
            $model->latestSourceSnapshotId = $map['LatestSourceSnapshotId'];
        }

        if (isset($map['NormalizerVersion'])) {
            $model->normalizerVersion = $map['NormalizerVersion'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Template'])) {
            $model->template = template::fromMap($map['Template']);
        }

        return $model;
    }
}
