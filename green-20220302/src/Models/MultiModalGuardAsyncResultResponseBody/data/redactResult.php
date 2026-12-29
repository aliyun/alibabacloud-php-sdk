<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Green\V20220302\Models\MultiModalGuardAsyncResultResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Green\V20220302\Models\MultiModalGuardAsyncResultResponseBody\data\redactResult\redactionSegments;
use AlibabaCloud\SDK\Green\V20220302\Models\MultiModalGuardAsyncResultResponseBody\data\redactResult\video;

class redactResult extends Model
{
    /**
     * @var string
     */
    public $processType;

    /**
     * @var redactionSegments[]
     */
    public $redactionSegments;

    /**
     * @var string
     */
    public $resultOssBucketName;

    /**
     * @var string
     */
    public $resultOssObjectName;

    /**
     * @var string
     */
    public $resultOssRegionId;

    /**
     * @var string
     */
    public $resultUrl;

    /**
     * @var string
     */
    public $sourceUrl;

    /**
     * @var string
     */
    public $status;

    /**
     * @var video
     */
    public $video;
    protected $_name = [
        'processType' => 'ProcessType',
        'redactionSegments' => 'RedactionSegments',
        'resultOssBucketName' => 'ResultOssBucketName',
        'resultOssObjectName' => 'ResultOssObjectName',
        'resultOssRegionId' => 'ResultOssRegionId',
        'resultUrl' => 'ResultUrl',
        'sourceUrl' => 'SourceUrl',
        'status' => 'Status',
        'video' => 'Video',
    ];

    public function validate()
    {
        if (\is_array($this->redactionSegments)) {
            Model::validateArray($this->redactionSegments);
        }
        if (null !== $this->video) {
            $this->video->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->processType) {
            $res['ProcessType'] = $this->processType;
        }

        if (null !== $this->redactionSegments) {
            if (\is_array($this->redactionSegments)) {
                $res['RedactionSegments'] = [];
                $n1 = 0;
                foreach ($this->redactionSegments as $item1) {
                    $res['RedactionSegments'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->resultOssBucketName) {
            $res['ResultOssBucketName'] = $this->resultOssBucketName;
        }

        if (null !== $this->resultOssObjectName) {
            $res['ResultOssObjectName'] = $this->resultOssObjectName;
        }

        if (null !== $this->resultOssRegionId) {
            $res['ResultOssRegionId'] = $this->resultOssRegionId;
        }

        if (null !== $this->resultUrl) {
            $res['ResultUrl'] = $this->resultUrl;
        }

        if (null !== $this->sourceUrl) {
            $res['SourceUrl'] = $this->sourceUrl;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->video) {
            $res['Video'] = null !== $this->video ? $this->video->toArray($noStream) : $this->video;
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
        if (isset($map['ProcessType'])) {
            $model->processType = $map['ProcessType'];
        }

        if (isset($map['RedactionSegments'])) {
            if (!empty($map['RedactionSegments'])) {
                $model->redactionSegments = [];
                $n1 = 0;
                foreach ($map['RedactionSegments'] as $item1) {
                    $model->redactionSegments[$n1] = redactionSegments::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ResultOssBucketName'])) {
            $model->resultOssBucketName = $map['ResultOssBucketName'];
        }

        if (isset($map['ResultOssObjectName'])) {
            $model->resultOssObjectName = $map['ResultOssObjectName'];
        }

        if (isset($map['ResultOssRegionId'])) {
            $model->resultOssRegionId = $map['ResultOssRegionId'];
        }

        if (isset($map['ResultUrl'])) {
            $model->resultUrl = $map['ResultUrl'];
        }

        if (isset($map['SourceUrl'])) {
            $model->sourceUrl = $map['SourceUrl'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Video'])) {
            $model->video = video::fromMap($map['Video']);
        }

        return $model;
    }
}
