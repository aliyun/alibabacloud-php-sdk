<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AnyTrans\V20250707\Models\CacheTranslateResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $hit;

    /**
     * @var string
     */
    public $targetText;

    /**
     * @var bool
     */
    public $updated;
    protected $_name = [
        'hit' => 'hit',
        'targetText' => 'targetText',
        'updated' => 'updated',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->hit) {
            $res['hit'] = $this->hit;
        }

        if (null !== $this->targetText) {
            $res['targetText'] = $this->targetText;
        }

        if (null !== $this->updated) {
            $res['updated'] = $this->updated;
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
        if (isset($map['hit'])) {
            $model->hit = $map['hit'];
        }

        if (isset($map['targetText'])) {
            $model->targetText = $map['targetText'];
        }

        if (isset($map['updated'])) {
            $model->updated = $map['updated'];
        }

        return $model;
    }
}
