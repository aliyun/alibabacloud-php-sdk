<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeIntakePreview extends Model
{
    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $description;

    /**
     * @var BrandKnowledgePageLink[]
     */
    public $pages;

    /**
     * @var string
     */
    public $sourceUrl;

    /**
     * @var string
     */
    public $title;
    protected $_name = [
        'content' => 'Content',
        'description' => 'Description',
        'pages' => 'Pages',
        'sourceUrl' => 'SourceUrl',
        'title' => 'Title',
    ];

    public function validate()
    {
        if (\is_array($this->pages)) {
            Model::validateArray($this->pages);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->pages) {
            if (\is_array($this->pages)) {
                $res['Pages'] = [];
                $n1 = 0;
                foreach ($this->pages as $item1) {
                    $res['Pages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->sourceUrl) {
            $res['SourceUrl'] = $this->sourceUrl;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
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
        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Pages'])) {
            if (!empty($map['Pages'])) {
                $model->pages = [];
                $n1 = 0;
                foreach ($map['Pages'] as $item1) {
                    $model->pages[$n1] = BrandKnowledgePageLink::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['SourceUrl'])) {
            $model->sourceUrl = $map['SourceUrl'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        return $model;
    }
}
