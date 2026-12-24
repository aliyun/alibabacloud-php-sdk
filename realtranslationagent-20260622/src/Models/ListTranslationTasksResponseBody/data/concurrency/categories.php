<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RealTranslationAgent\V20260622\Models\ListTranslationTasksResponseBody\data\concurrency;

use AlibabaCloud\Dara\Model;

class categories extends Model
{
    /**
     * @var int
     */
    public $limit;

    /**
     * @var int
     */
    public $processingTaskCount;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'limit' => 'Limit',
        'processingTaskCount' => 'ProcessingTaskCount',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->limit) {
            $res['Limit'] = $this->limit;
        }

        if (null !== $this->processingTaskCount) {
            $res['ProcessingTaskCount'] = $this->processingTaskCount;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Limit'])) {
            $model->limit = $map['Limit'];
        }

        if (isset($map['ProcessingTaskCount'])) {
            $model->processingTaskCount = $map['ProcessingTaskCount'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
