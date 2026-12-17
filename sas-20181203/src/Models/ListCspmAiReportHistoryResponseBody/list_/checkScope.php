<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\ListCspmAiReportHistoryResponseBody\list_;

use AlibabaCloud\Dara\Model;

class checkScope extends Model
{
    /**
     * @var int[]
     */
    public $standardIds;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'standardIds' => 'StandardIds',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->standardIds)) {
            Model::validateArray($this->standardIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->standardIds) {
            if (\is_array($this->standardIds)) {
                $res['StandardIds'] = [];
                $n1 = 0;
                foreach ($this->standardIds as $item1) {
                    $res['StandardIds'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['StandardIds'])) {
            if (!empty($map['StandardIds'])) {
                $model->standardIds = [];
                $n1 = 0;
                foreach ($map['StandardIds'] as $item1) {
                    $model->standardIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
