<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\TagMetaAssetRequest\metaItems;

class TagMetaAssetRequest extends Model
{
    /**
     * @var bool
     */
    public $createTagIfNotExists;

    /**
     * @var metaItems[]
     */
    public $metaItems;

    /**
     * @var string
     */
    public $metaType;

    /**
     * @var string
     */
    public $tagName;

    /**
     * @var bool
     */
    public $tagSpread;

    /**
     * @var int
     */
    public $tid;
    protected $_name = [
        'createTagIfNotExists' => 'CreateTagIfNotExists',
        'metaItems' => 'MetaItems',
        'metaType' => 'MetaType',
        'tagName' => 'TagName',
        'tagSpread' => 'TagSpread',
        'tid' => 'Tid',
    ];

    public function validate()
    {
        if (\is_array($this->metaItems)) {
            Model::validateArray($this->metaItems);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTagIfNotExists) {
            $res['CreateTagIfNotExists'] = $this->createTagIfNotExists;
        }

        if (null !== $this->metaItems) {
            if (\is_array($this->metaItems)) {
                $res['MetaItems'] = [];
                $n1 = 0;
                foreach ($this->metaItems as $item1) {
                    $res['MetaItems'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->metaType) {
            $res['MetaType'] = $this->metaType;
        }

        if (null !== $this->tagName) {
            $res['TagName'] = $this->tagName;
        }

        if (null !== $this->tagSpread) {
            $res['TagSpread'] = $this->tagSpread;
        }

        if (null !== $this->tid) {
            $res['Tid'] = $this->tid;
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
        if (isset($map['CreateTagIfNotExists'])) {
            $model->createTagIfNotExists = $map['CreateTagIfNotExists'];
        }

        if (isset($map['MetaItems'])) {
            if (!empty($map['MetaItems'])) {
                $model->metaItems = [];
                $n1 = 0;
                foreach ($map['MetaItems'] as $item1) {
                    $model->metaItems[$n1] = metaItems::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['MetaType'])) {
            $model->metaType = $map['MetaType'];
        }

        if (isset($map['TagName'])) {
            $model->tagName = $map['TagName'];
        }

        if (isset($map['TagSpread'])) {
            $model->tagSpread = $map['TagSpread'];
        }

        if (isset($map['Tid'])) {
            $model->tid = $map['Tid'];
        }

        return $model;
    }
}
