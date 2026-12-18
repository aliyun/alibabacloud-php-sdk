<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeClaim extends Model
{
    /**
     * @var string
     */
    public $claim;

    /**
     * @var string
     */
    public $excerpt;

    /**
     * @var string
     */
    public $sourceId;

    /**
     * @var string
     */
    public $sourceTitle;
    protected $_name = [
        'claim' => 'Claim',
        'excerpt' => 'Excerpt',
        'sourceId' => 'SourceId',
        'sourceTitle' => 'SourceTitle',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->claim) {
            $res['Claim'] = $this->claim;
        }

        if (null !== $this->excerpt) {
            $res['Excerpt'] = $this->excerpt;
        }

        if (null !== $this->sourceId) {
            $res['SourceId'] = $this->sourceId;
        }

        if (null !== $this->sourceTitle) {
            $res['SourceTitle'] = $this->sourceTitle;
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
        if (isset($map['Claim'])) {
            $model->claim = $map['Claim'];
        }

        if (isset($map['Excerpt'])) {
            $model->excerpt = $map['Excerpt'];
        }

        if (isset($map['SourceId'])) {
            $model->sourceId = $map['SourceId'];
        }

        if (isset($map['SourceTitle'])) {
            $model->sourceTitle = $map['SourceTitle'];
        }

        return $model;
    }
}
