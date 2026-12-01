<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models\GetEntityPortraitResponseBody\sections;

use AlibabaCloud\Dara\Model;

class sourceDocuments extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $docSlug;

    /**
     * @var string
     */
    public $source;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'content' => 'content',
        'docSlug' => 'docSlug',
        'source' => 'source',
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

        if (null !== $this->docSlug) {
            $res['docSlug'] = $this->docSlug;
        }

        if (null !== $this->source) {
            $res['source'] = $this->source;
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

        if (isset($map['docSlug'])) {
            $model->docSlug = $map['docSlug'];
        }

        if (isset($map['source'])) {
            $model->source = $map['source'];
        }

        if (isset($map['title'])) {
            $model->title = $map['title'];
        }

        return $model;
    }
}
