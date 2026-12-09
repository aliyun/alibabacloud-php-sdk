<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Paidlc\V20201203\Models;

use AlibabaCloud\Dara\Model;

class UpdateJobContext extends Model
{
    /**
     * @var UpdateJobField[]
     */
    public $updateJobFields;
    protected $_name = [
        'updateJobFields' => 'UpdateJobFields',
    ];

    public function validate()
    {
        if (\is_array($this->updateJobFields)) {
            Model::validateArray($this->updateJobFields);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->updateJobFields) {
            if (\is_array($this->updateJobFields)) {
                $res['UpdateJobFields'] = [];
                $n1 = 0;
                foreach ($this->updateJobFields as $item1) {
                    $res['UpdateJobFields'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['UpdateJobFields'])) {
            if (!empty($map['UpdateJobFields'])) {
                $model->updateJobFields = [];
                $n1 = 0;
                foreach ($map['UpdateJobFields'] as $item1) {
                    $model->updateJobFields[$n1] = UpdateJobField::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
