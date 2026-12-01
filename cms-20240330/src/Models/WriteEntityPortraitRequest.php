<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class WriteEntityPortraitRequest extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $dimension;

    /**
     * @var string
     */
    public $docSlug;

    /**
     * @var string
     */
    public $kind;

    /**
     * @var string
     */
    public $occurredAt;

    /**
     * @var string
     */
    public $source;

    /**
     * @var bool
     */
    public $syncIngest;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'content' => 'content',
        'dimension' => 'dimension',
        'docSlug' => 'docSlug',
        'kind' => 'kind',
        'occurredAt' => 'occurredAt',
        'source' => 'source',
        'syncIngest' => 'syncIngest',
        'title' => 'title',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->dimension) {
            $res['dimension'] = $this->dimension;
        }

        if (null !== $this->docSlug) {
            $res['docSlug'] = $this->docSlug;
        }

        if (null !== $this->kind) {
            $res['kind'] = $this->kind;
        }

        if (null !== $this->occurredAt) {
            $res['occurredAt'] = $this->occurredAt;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
        }

        if (null !== $this->syncIngest) {
            $res['syncIngest'] = $this->syncIngest;
        }

        if (null !== $this->title) {
            $res['title'] = $this->title;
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
        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['dimension'])) {
            $model->dimension = $map['dimension'];
        }

        if (isset($map['docSlug'])) {
            $model->docSlug = $map['docSlug'];
        }

        if (isset($map['kind'])) {
            $model->kind = $map['kind'];
        }

        if (isset($map['occurredAt'])) {
            $model->occurredAt = $map['occurredAt'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        if (isset($map['syncIngest'])) {
            $model->syncIngest = $map['syncIngest'];
        }

        if (isset($map['title'])) {
            $model->title = $map['title'];
        }

        return $model;
    }
}
