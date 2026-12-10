<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cms\V20240330\Models;

use AlibabaCloud\Dara\Model;

class AlertTargetConflictCountsByType extends Model
{
    /**
     * @var int
     */
    public $alertRobot;

    /**
     * @var int
     */
    public $contact;

    /**
     * @var int
     */
    public $contactGroup;

    /**
     * @var int
     */
    public $webhook;
    protected $_name = [
        'alertRobot' => 'alertRobot',
        'contact' => 'contact',
        'contactGroup' => 'contactGroup',
        'webhook' => 'webhook',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alertRobot) {
            $res['alertRobot'] = $this->alertRobot;
        }

        if (null !== $this->contact) {
            $res['contact'] = $this->contact;
        }

        if (null !== $this->contactGroup) {
            $res['contactGroup'] = $this->contactGroup;
        }

        if (null !== $this->webhook) {
            $res['webhook'] = $this->webhook;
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
        if (isset($map['alertRobot'])) {
            $model->alertRobot = $map['alertRobot'];
        }

        if (isset($map['contact'])) {
            $model->contact = $map['contact'];
        }

        if (isset($map['contactGroup'])) {
            $model->contactGroup = $map['contactGroup'];
        }

        if (isset($map['webhook'])) {
            $model->webhook = $map['webhook'];
        }

        return $model;
    }
}
