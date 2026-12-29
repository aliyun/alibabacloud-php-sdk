<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AirticketOpen\V20230117\Models\TravelokaIssueResponseBody\data\booking\rooms\guestInfo;

use AlibabaCloud\Dara\Model;

class guests extends Model
{
    /**
     * @var string
     */
    public $tracerId;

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
    public $title;
    protected $_name = [
        'tracerId' => 'TracerId',
        'firstName' => 'firstName',
        'lastName' => 'lastName',
        'title' => 'title',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->tracerId) {
            $res['TracerId'] = $this->tracerId;
        }

        if (null !== $this->firstName) {
            $res['firstName'] = $this->firstName;
        }

        if (null !== $this->lastName) {
            $res['lastName'] = $this->lastName;
        }

        if (null !== $this->title) {
            $res['title'] = $this->title;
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

        if (isset($map['firstName'])) {
            $model->firstName = $map['firstName'];
        }

        if (isset($map['lastName'])) {
            $model->lastName = $map['lastName'];
        }

        if (isset($map['title'])) {
            $model->title = $map['title'];
        }

        return $model;
    }
}
