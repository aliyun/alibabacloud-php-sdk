<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ComparePipelineVersionsRequest;

use AlibabaCloud\Dara\Model;

class compareCommand extends Model
{
    /**
     * @var int
     */
    public $leftVersion;

    /**
     * @var int
     */
    public $pipelineId;

    /**
     * @var int
     */
    public $rightVersion;
    protected $_name = [
        'leftVersion' => 'LeftVersion',
        'pipelineId' => 'PipelineId',
        'rightVersion' => 'RightVersion',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->leftVersion) {
            $res['LeftVersion'] = $this->leftVersion;
        }

        if (null !== $this->pipelineId) {
            $res['PipelineId'] = $this->pipelineId;
        }

        if (null !== $this->rightVersion) {
            $res['RightVersion'] = $this->rightVersion;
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
        if (isset($map['LeftVersion'])) {
            $model->leftVersion = $map['LeftVersion'];
        }

        if (isset($map['PipelineId'])) {
            $model->pipelineId = $map['PipelineId'];
        }

        if (isset($map['RightVersion'])) {
            $model->rightVersion = $map['RightVersion'];
        }

        return $model;
    }
}
