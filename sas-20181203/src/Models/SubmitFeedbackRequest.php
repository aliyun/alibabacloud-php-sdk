<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class SubmitFeedbackRequest extends Model
{
    /**
     * @var string[]
     */
    public $userAttachments;

    /**
     * @var string
     */
    public $userContent;
    protected $_name = [
        'userAttachments' => 'UserAttachments',
        'userContent' => 'UserContent',
    ];

    public function validate()
    {
        if (\is_array($this->userAttachments)) {
            Model::validateArray($this->userAttachments);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->userAttachments) {
            if (\is_array($this->userAttachments)) {
                $res['UserAttachments'] = [];
                $n1 = 0;
                foreach ($this->userAttachments as $item1) {
                    $res['UserAttachments'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->userContent) {
            $res['UserContent'] = $this->userContent;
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
        if (isset($map['UserAttachments'])) {
            if (!empty($map['UserAttachments'])) {
                $model->userAttachments = [];
                $n1 = 0;
                foreach ($map['UserAttachments'] as $item1) {
                    $model->userAttachments[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['UserContent'])) {
            $model->userContent = $map['UserContent'];
        }

        return $model;
    }
}
