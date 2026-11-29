<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelinesResponseBody\pipelines;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelinesResponseBody\pipelines\source\dataset;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelinesResponseBody\pipelines\source\inputFields;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelinesResponseBody\pipelines\source\logstore;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\ListPipelinesResponseBody\pipelines\source\trajectory;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\PipelineOssSource;

class source extends Model
{
    /**
     * @var dataset
     */
    public $dataset;

    /**
     * @var inputFields[]
     */
    public $inputFields;

    /**
     * @var logstore
     */
    public $logstore;

    /**
     * @var PipelineOssSource
     */
    public $oss;

    /**
     * @var trajectory
     */
    public $trajectory;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'dataset' => 'dataset',
        'inputFields' => 'inputFields',
        'logstore' => 'logstore',
        'oss' => 'oss',
        'trajectory' => 'trajectory',
        'type' => 'type',
    ];

    public function validate()
    {
        if (null !== $this->dataset) {
            $this->dataset->validate();
        }
        if (\is_array($this->inputFields)) {
            Model::validateArray($this->inputFields);
        }
        if (null !== $this->logstore) {
            $this->logstore->validate();
        }
        if (null !== $this->oss) {
            $this->oss->validate();
        }
        if (null !== $this->trajectory) {
            $this->trajectory->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataset) {
            $res['dataset'] = null !== $this->dataset ? $this->dataset->toArray($noStream) : $this->dataset;
        }

        if (null !== $this->inputFields) {
            if (\is_array($this->inputFields)) {
                $res['inputFields'] = [];
                $n1 = 0;
                foreach ($this->inputFields as $item1) {
                    $res['inputFields'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->logstore) {
            $res['logstore'] = null !== $this->logstore ? $this->logstore->toArray($noStream) : $this->logstore;
        }

        if (null !== $this->oss) {
            $res['oss'] = null !== $this->oss ? $this->oss->toArray($noStream) : $this->oss;
        }

        if (null !== $this->trajectory) {
            $res['trajectory'] = null !== $this->trajectory ? $this->trajectory->toArray($noStream) : $this->trajectory;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['dataset'])) {
            $model->dataset = dataset::fromMap($map['dataset']);
        }

        if (isset($map['inputFields'])) {
            if (!empty($map['inputFields'])) {
                $model->inputFields = [];
                $n1 = 0;
                foreach ($map['inputFields'] as $item1) {
                    $model->inputFields[$n1] = inputFields::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['logstore'])) {
            $model->logstore = logstore::fromMap($map['logstore']);
        }

        if (isset($map['oss'])) {
            $model->oss = PipelineOssSource::fromMap($map['oss']);
        }

        if (isset($map['trajectory'])) {
            $model->trajectory = trajectory::fromMap($map['trajectory']);
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
