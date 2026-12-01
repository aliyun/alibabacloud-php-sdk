<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitGraphResponseBody;

use AlibabaCloud\Dara\Model;

class edges extends Model
{
    /**
     * @var string
     */
    public $entityName;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $linkType;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $target;

    /**
     * @var float
     */
    public $weight;
    protected $_name = [
        'entityName' => 'entityName',
        'id' => 'id',
        'linkType' => 'linkType',
        'source' => 'source',
        'target' => 'target',
        'weight' => 'weight',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->entityName) {
            $res['entityName'] = $this->entityName;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->linkType) {
            $res['linkType'] = $this->linkType;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
        }

        if (null !== $this->target) {
            $res['target'] = $this->target;
        }

        if (null !== $this->weight) {
            $res['weight'] = $this->weight;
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
        if (isset($map['entityName'])) {
            $model->entityName = $map['entityName'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['linkType'])) {
            $model->linkType = $map['linkType'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        if (isset($map['target'])) {
            $model->target = $map['target'];
        }

        if (isset($map['weight'])) {
            $model->weight = $map['weight'];
        }

        return $model;
    }
}
