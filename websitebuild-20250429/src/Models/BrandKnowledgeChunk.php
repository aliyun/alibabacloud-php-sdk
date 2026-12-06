<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeChunk extends Model
{
    /**
     * @var string
     */
    public $chunkId;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $hierarchicalTitle;

    /**
     * @var int
     */
    public $pageNumber;
    protected $_name = [
        'chunkId' => 'ChunkId',
        'content' => 'Content',
        'hierarchicalTitle' => 'HierarchicalTitle',
        'pageNumber' => 'PageNumber',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->chunkId) {
            $res['ChunkId'] = $this->chunkId;
        }

        if (null !== $this->content) {
            $res['Content'] = $this->content;
        }

        if (null !== $this->hierarchicalTitle) {
            $res['HierarchicalTitle'] = $this->hierarchicalTitle;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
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
        if (isset($map['ChunkId'])) {
            $model->chunkId = $map['ChunkId'];
        }

        if (isset($map['Content'])) {
            $model->content = $map['Content'];
        }

        if (isset($map['HierarchicalTitle'])) {
            $model->hierarchicalTitle = $map['HierarchicalTitle'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        return $model;
    }
}
