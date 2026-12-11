<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\VisitDetailResponseBody\data;

use AlibabaCloud\Dara\Model;

class noteList extends Model
{
    /**
     * @var string
     */
    public $bizProgress;

    /**
     * @var string
     */
    public $contacts;

    /**
     * @var string
     */
    public $noteId;

    /**
     * @var string
     */
    public $noteTime;

    /**
     * @var string
     */
    public $phoneNumber;

    /**
     * @var string
     */
    public $pushPlan;
    protected $_name = [
        'bizProgress' => 'BizProgress',
        'contacts' => 'Contacts',
        'noteId' => 'NoteId',
        'noteTime' => 'NoteTime',
        'phoneNumber' => 'PhoneNumber',
        'pushPlan' => 'PushPlan',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->bizProgress) {
            $res['BizProgress'] = $this->bizProgress;
        }

        if (null !== $this->contacts) {
            $res['Contacts'] = $this->contacts;
        }

        if (null !== $this->noteId) {
            $res['NoteId'] = $this->noteId;
        }

        if (null !== $this->noteTime) {
            $res['NoteTime'] = $this->noteTime;
        }

        if (null !== $this->phoneNumber) {
            $res['PhoneNumber'] = $this->phoneNumber;
        }

        if (null !== $this->pushPlan) {
            $res['PushPlan'] = $this->pushPlan;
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
        if (isset($map['BizProgress'])) {
            $model->bizProgress = $map['BizProgress'];
        }

        if (isset($map['Contacts'])) {
            $model->contacts = $map['Contacts'];
        }

        if (isset($map['NoteId'])) {
            $model->noteId = $map['NoteId'];
        }

        if (isset($map['NoteTime'])) {
            $model->noteTime = $map['NoteTime'];
        }

        if (isset($map['PhoneNumber'])) {
            $model->phoneNumber = $map['PhoneNumber'];
        }

        if (isset($map['PushPlan'])) {
            $model->pushPlan = $map['PushPlan'];
        }

        return $model;
    }
}
