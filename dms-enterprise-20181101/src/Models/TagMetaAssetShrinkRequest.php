<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models;

use AlibabaCloud\Dara\Model;

class TagMetaAssetShrinkRequest extends Model
{
    /**
     * @var bool
     */
    public $createTagIfNotExists;

    /**
     * @var string
     */
    public $metaItemsShrink;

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
        'metaItemsShrink' => 'MetaItems',
        'metaType' => 'MetaType',
        'tagName' => 'TagName',
        'tagSpread' => 'TagSpread',
        'tid' => 'Tid',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createTagIfNotExists) {
            $res['CreateTagIfNotExists'] = $this->createTagIfNotExists;
        }

        if (null !== $this->metaItemsShrink) {
            $res['MetaItems'] = $this->metaItemsShrink;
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
            $model->metaItemsShrink = $map['MetaItems'];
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
