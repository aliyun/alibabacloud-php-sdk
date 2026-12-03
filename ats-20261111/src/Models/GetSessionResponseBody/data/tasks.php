<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\tasks\businessTaskRef;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\tasks\taskRef;

class tasks extends Model
{
    /**
     * @var businessTaskRef
     */
    public $businessTaskRef;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $stage;

    /**
     * @var taskRef
     */
    public $taskRef;
    protected $_name = [
        'businessTaskRef' => 'BusinessTaskRef',
        'name' => 'Name',
        'revision' => 'Revision',
        'stage' => 'Stage',
        'taskRef' => 'TaskRef',
    ];

    public function validate()
    {
        if (null !== $this->businessTaskRef) {
            $this->businessTaskRef->validate();
        }
        if (null !== $this->taskRef) {
            $this->taskRef->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessTaskRef) {
            $res['BusinessTaskRef'] = null !== $this->businessTaskRef ? $this->businessTaskRef->toArray($noStream) : $this->businessTaskRef;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->stage) {
            $res['Stage'] = $this->stage;
        }

        if (null !== $this->taskRef) {
            $res['TaskRef'] = null !== $this->taskRef ? $this->taskRef->toArray($noStream) : $this->taskRef;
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
        if (isset($map['BusinessTaskRef'])) {
            $model->businessTaskRef = businessTaskRef::fromMap($map['BusinessTaskRef']);
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['Stage'])) {
            $model->stage = $map['Stage'];
        }

        if (isset($map['TaskRef'])) {
            $model->taskRef = taskRef::fromMap($map['TaskRef']);
        }

        return $model;
    }
}
