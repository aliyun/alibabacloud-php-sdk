<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentLoop\V20260520\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentLoop\V20260520\Models\GetDatasetResponseBody\attribution;

class GetDatasetResponseBody extends Model
{
    /**
     * @var string
     */
    public $agentSpace;

    /**
     * @var attribution
     */
    public $attribution;

    /**
     * @var string
     */
    public $createTime;

    /**
     * @var string
     */
    public $datasetName;

    /**
     * @var string
     */
    public $description;

    /**
     * @var bool
     */
    public $isFavorite;

    /**
     * @var string[][]
     */
    public $labels;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var IndexKey[]
     */
    public $schema;

    /**
     * @var int
     */
    public $ttlDays;

    /**
     * @var string
     */
    public $updateTime;
    protected $_name = [
        'agentSpace' => 'agentSpace',
        'attribution' => 'attribution',
        'createTime' => 'createTime',
        'datasetName' => 'datasetName',
        'description' => 'description',
        'isFavorite' => 'isFavorite',
        'labels' => 'labels',
        'regionId' => 'regionId',
        'requestId' => 'requestId',
        'schema' => 'schema',
        'ttlDays' => 'ttlDays',
        'updateTime' => 'updateTime',
    ];

    public function validate()
    {
        if (null !== $this->attribution) {
            $this->attribution->validate();
        }
        if (\is_array($this->labels)) {
            Model::validateArray($this->labels);
        }
        if (\is_array($this->schema)) {
            Model::validateArray($this->schema);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->agentSpace) {
            $res['agentSpace'] = $this->agentSpace;
        }

        if (null !== $this->attribution) {
            $res['attribution'] = null !== $this->attribution ? $this->attribution->toArray($noStream) : $this->attribution;
        }

        if (null !== $this->createTime) {
            $res['createTime'] = $this->createTime;
        }

        if (null !== $this->datasetName) {
            $res['datasetName'] = $this->datasetName;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->isFavorite) {
            $res['isFavorite'] = $this->isFavorite;
        }

        if (null !== $this->labels) {
            if (\is_array($this->labels)) {
                $res['labels'] = [];
                foreach ($this->labels as $key1 => $value1) {
                    if (\is_array($value1)) {
                        $res['labels'][$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $res['labels'][$key1][$n2] = $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (null !== $this->regionId) {
            $res['regionId'] = $this->regionId;
        }

        if (null !== $this->requestId) {
            $res['requestId'] = $this->requestId;
        }

        if (null !== $this->schema) {
            if (\is_array($this->schema)) {
                $res['schema'] = [];
                foreach ($this->schema as $key1 => $value1) {
                    $res['schema'][$key1] = null !== $value1 ? $value1->toArray($noStream) : $value1;
                }
            }
        }

        if (null !== $this->ttlDays) {
            $res['ttlDays'] = $this->ttlDays;
        }

        if (null !== $this->updateTime) {
            $res['updateTime'] = $this->updateTime;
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
        if (isset($map['agentSpace'])) {
            $model->agentSpace = $map['agentSpace'];
        }

        if (isset($map['attribution'])) {
            $model->attribution = attribution::fromMap($map['attribution']);
        }

        if (isset($map['createTime'])) {
            $model->createTime = $map['createTime'];
        }

        if (isset($map['datasetName'])) {
            $model->datasetName = $map['datasetName'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['isFavorite'])) {
            $model->isFavorite = $map['isFavorite'];
        }

        if (isset($map['labels'])) {
            if (!empty($map['labels'])) {
                $model->labels = [];
                foreach ($map['labels'] as $key1 => $value1) {
                    if (!empty($value1)) {
                        $model->labels[$key1] = [];
                        $n2 = 0;
                        foreach ($value1 as $item2) {
                            $model->labels[$key1][$n2] = $item2;
                            ++$n2;
                        }
                    }
                }
            }
        }

        if (isset($map['regionId'])) {
            $model->regionId = $map['regionId'];
        }

        if (isset($map['requestId'])) {
            $model->requestId = $map['requestId'];
        }

        if (isset($map['schema'])) {
            if (!empty($map['schema'])) {
                $model->schema = [];
                foreach ($map['schema'] as $key1 => $value1) {
                    $model->schema[$key1] = IndexKey::fromMap($value1);
                }
            }
        }

        if (isset($map['ttlDays'])) {
            $model->ttlDays = $map['ttlDays'];
        }

        if (isset($map['updateTime'])) {
            $model->updateTime = $map['updateTime'];
        }

        return $model;
    }
}
