<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\GetEmbodiedOperatorTaskResponseBody;

use AlibabaCloud\Dara\Model;

class input extends Model
{
    /**
     * @var string
     */
    public $datasetId;

    /**
     * @var string[]
     */
    public $datasetUris;

    /**
     * @var string
     */
    public $sourceId;

    /**
     * @var string
     */
    public $type;

    /**
     * @var string
     */
    public $versionId;

    /**
     * @var string
     */
    public $videoUri;
    protected $_name = [
        'datasetId' => 'DatasetId',
        'datasetUris' => 'DatasetUris',
        'sourceId' => 'SourceId',
        'type' => 'Type',
        'versionId' => 'VersionId',
        'videoUri' => 'VideoUri',
    ];

    public function validate()
    {
        if (\is_array($this->datasetUris)) {
            Model::validateArray($this->datasetUris);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->datasetId) {
            $res['DatasetId'] = $this->datasetId;
        }

        if (null !== $this->datasetUris) {
            if (\is_array($this->datasetUris)) {
                $res['DatasetUris'] = [];
                $n1 = 0;
                foreach ($this->datasetUris as $item1) {
                    $res['DatasetUris'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceId) {
            $res['SourceId'] = $this->sourceId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
        }

        if (null !== $this->versionId) {
            $res['VersionId'] = $this->versionId;
        }

        if (null !== $this->videoUri) {
            $res['VideoUri'] = $this->videoUri;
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
        if (isset($map['DatasetId'])) {
            $model->datasetId = $map['DatasetId'];
        }

        if (isset($map['DatasetUris'])) {
            if (!empty($map['DatasetUris'])) {
                $model->datasetUris = [];
                $n1 = 0;
                foreach ($map['DatasetUris'] as $item1) {
                    $model->datasetUris[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceId'])) {
            $model->sourceId = $map['SourceId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        if (isset($map['VersionId'])) {
            $model->versionId = $map['VersionId'];
        }

        if (isset($map['VideoUri'])) {
            $model->videoUri = $map['VideoUri'];
        }

        return $model;
    }
}
