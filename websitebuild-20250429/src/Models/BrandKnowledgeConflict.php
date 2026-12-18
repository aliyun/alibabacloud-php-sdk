<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeConflict extends Model
{
    /**
     * @var BrandKnowledgeClaim
     */
    public $a;

    /**
     * @var BrandKnowledgeClaim
     */
    public $b;

    /**
     * @var string
     */
    public $topic;
    protected $_name = [
        'a' => 'A',
        'b' => 'B',
        'topic' => 'Topic',
    ];

    public function validate()
    {
        if (null !== $this->a) {
            $this->a->validate();
        }
        if (null !== $this->b) {
            $this->b->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->a) {
            $res['A'] = null !== $this->a ? $this->a->toArray($noStream) : $this->a;
        }

        if (null !== $this->b) {
            $res['B'] = null !== $this->b ? $this->b->toArray($noStream) : $this->b;
        }

        if (null !== $this->topic) {
            $res['Topic'] = $this->topic;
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
        if (isset($map['A'])) {
            $model->a = BrandKnowledgeClaim::fromMap($map['A']);
        }

        if (isset($map['B'])) {
            $model->b = BrandKnowledgeClaim::fromMap($map['B']);
        }

        if (isset($map['Topic'])) {
            $model->topic = $map['Topic'];
        }

        return $model;
    }
}
