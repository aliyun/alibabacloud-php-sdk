<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Health\V20261215\Models\GetIncidentResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Health\V20261215\Models\GetIncidentResponseBody\data\title;

class data extends Model
{
    /**
     * @var int
     */
    public $endTimeStamp;

    /**
     * @var int
     */
    public $lastUpdateTimeStamp;

    /**
     * @var string
     */
    public $phdType;

    /**
     * @var int
     */
    public $startTimeStamp;

    /**
     * @var int
     */
    public $status;

    /**
     * @var title
     */
    public $title;

    /**
     * @var string
     */
    public $vid;
    protected $_name = [
        'endTimeStamp' => 'EndTimeStamp',
        'lastUpdateTimeStamp' => 'LastUpdateTimeStamp',
        'phdType' => 'PhdType',
        'startTimeStamp' => 'StartTimeStamp',
        'status' => 'Status',
        'title' => 'Title',
        'vid' => 'Vid',
    ];

    public function validate()
    {
        if (null !== $this->title) {
            $this->title->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->endTimeStamp) {
            $res['EndTimeStamp'] = $this->endTimeStamp;
        }

        if (null !== $this->lastUpdateTimeStamp) {
            $res['LastUpdateTimeStamp'] = $this->lastUpdateTimeStamp;
        }

        if (null !== $this->phdType) {
            $res['PhdType'] = $this->phdType;
        }

        if (null !== $this->startTimeStamp) {
            $res['StartTimeStamp'] = $this->startTimeStamp;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->title) {
            $res['Title'] = null !== $this->title ? $this->title->toArray($noStream) : $this->title;
        }

        if (null !== $this->vid) {
            $res['Vid'] = $this->vid;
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
        if (isset($map['EndTimeStamp'])) {
            $model->endTimeStamp = $map['EndTimeStamp'];
        }

        if (isset($map['LastUpdateTimeStamp'])) {
            $model->lastUpdateTimeStamp = $map['LastUpdateTimeStamp'];
        }

        if (isset($map['PhdType'])) {
            $model->phdType = $map['PhdType'];
        }

        if (isset($map['StartTimeStamp'])) {
            $model->startTimeStamp = $map['StartTimeStamp'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['Title'])) {
            $model->title = title::fromMap($map['Title']);
        }

        if (isset($map['Vid'])) {
            $model->vid = $map['Vid'];
        }

        return $model;
    }
}
