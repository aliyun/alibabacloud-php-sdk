<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaBookResponseBody\data\bookSpec;

use AlibabaCloud\Dara\Model;

class contact extends Model
{
    /**
     * @var string
     */
    public $tracerId;

    /**
     * @var string
     */
    public $email;

    /**
     * @var string
     */
    public $firstName;

    /**
     * @var string
     */
    public $lastName;

    /**
     * @var string
     */
    public $personTitle;

    /**
     * @var string[]
     */
    public $phone;
    protected $_name = [
        'tracerId' => 'TracerId',
        'email' => 'email',
        'firstName' => 'firstName',
        'lastName' => 'lastName',
        'personTitle' => 'personTitle',
        'phone' => 'phone',
    ];

    public function validate()
    {
        if (\is_array($this->phone)) {
            Model::validateArray($this->phone);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->email) {
            $res['email'] = $this->email;
        }

        if (null !== $this->firstName) {
            $res['firstName'] = $this->firstName;
        }

        if (null !== $this->lastName) {
            $res['lastName'] = $this->lastName;
        }

        if (null !== $this->personTitle) {
            $res['personTitle'] = $this->personTitle;
        }

        if (null !== $this->phone) {
            if (\is_array($this->phone)) {
                $res['phone'] = [];
                $n1 = 0;
                foreach ($this->phone as $item1) {
                    $res['phone'][$n1] = $item1;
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
        if (isset($map['TracerId'])) {
            $model->tracerId = $map['TracerId'];
        }

        if (isset($map['email'])) {
            $model->email = $map['email'];
        }

        if (isset($map['firstName'])) {
            $model->firstName = $map['firstName'];
        }

        if (isset($map['lastName'])) {
            $model->lastName = $map['lastName'];
        }

        if (isset($map['personTitle'])) {
            $model->personTitle = $map['personTitle'];
        }

        if (isset($map['phone'])) {
            if (!empty($map['phone'])) {
                $model->phone = [];
                $n1 = 0;
                foreach ($map['phone'] as $item1) {
                    $model->phone[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
