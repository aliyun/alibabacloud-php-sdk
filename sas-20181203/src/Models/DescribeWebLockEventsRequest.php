<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class DescribeWebLockEventsRequest extends Model
{
    /**
     * @var int
     */
    public $aliUid;

    /**
     * @var string
     */
    public $bid;

    /**
     * @var int
     */
    public $currentPage;

    /**
     * @var string
     */
    public $dealed;

    /**
     * @var string
     */
    public $eventIds;

    /**
     * @var string
     */
    public $eventName;

    /**
     * @var string
     */
    public $from;

    /**
     * @var int
     */
    public $gmtEventEndTs;

    /**
     * @var int
     */
    public $gmtEventStartTs;

    /**
     * @var string
     */
    public $groupId;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $level;

    /**
     * @var string
     */
    public $operation;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $processName;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var string
     */
    public $statusList;

    /**
     * @var string
     */
    public $tag;

    /**
     * @var int
     */
    public $timeBegin;

    /**
     * @var int
     */
    public $timeEnd;

    /**
     * @var string
     */
    public $uuid;

    /**
     * @var string
     */
    public $uuids;
    protected $_name = [
        'aliUid' => 'AliUid',
        'bid' => 'Bid',
        'currentPage' => 'CurrentPage',
        'dealed' => 'Dealed',
        'eventIds' => 'EventIds',
        'eventName' => 'EventName',
        'from' => 'From',
        'gmtEventEndTs' => 'GmtEventEndTs',
        'gmtEventStartTs' => 'GmtEventStartTs',
        'groupId' => 'GroupId',
        'lang' => 'Lang',
        'level' => 'Level',
        'operation' => 'Operation',
        'pageSize' => 'PageSize',
        'processName' => 'ProcessName',
        'remark' => 'Remark',
        'statusList' => 'StatusList',
        'tag' => 'Tag',
        'timeBegin' => 'TimeBegin',
        'timeEnd' => 'TimeEnd',
        'uuid' => 'Uuid',
        'uuids' => 'Uuids',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->aliUid) {
            $res['AliUid'] = $this->aliUid;
        }

        if (null !== $this->bid) {
            $res['Bid'] = $this->bid;
        }

        if (null !== $this->currentPage) {
            $res['CurrentPage'] = $this->currentPage;
        }

        if (null !== $this->dealed) {
            $res['Dealed'] = $this->dealed;
        }

        if (null !== $this->eventIds) {
            $res['EventIds'] = $this->eventIds;
        }

        if (null !== $this->eventName) {
            $res['EventName'] = $this->eventName;
        }

        if (null !== $this->from) {
            $res['From'] = $this->from;
        }

        if (null !== $this->gmtEventEndTs) {
            $res['GmtEventEndTs'] = $this->gmtEventEndTs;
        }

        if (null !== $this->gmtEventStartTs) {
            $res['GmtEventStartTs'] = $this->gmtEventStartTs;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->level) {
            $res['Level'] = $this->level;
        }

        if (null !== $this->operation) {
            $res['Operation'] = $this->operation;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->processName) {
            $res['ProcessName'] = $this->processName;
        }

        if (null !== $this->remark) {
            $res['Remark'] = $this->remark;
        }

        if (null !== $this->statusList) {
            $res['StatusList'] = $this->statusList;
        }

        if (null !== $this->tag) {
            $res['Tag'] = $this->tag;
        }

        if (null !== $this->timeBegin) {
            $res['TimeBegin'] = $this->timeBegin;
        }

        if (null !== $this->timeEnd) {
            $res['TimeEnd'] = $this->timeEnd;
        }

        if (null !== $this->uuid) {
            $res['Uuid'] = $this->uuid;
        }

        if (null !== $this->uuids) {
            $res['Uuids'] = $this->uuids;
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
        if (isset($map['AliUid'])) {
            $model->aliUid = $map['AliUid'];
        }

        if (isset($map['Bid'])) {
            $model->bid = $map['Bid'];
        }

        if (isset($map['CurrentPage'])) {
            $model->currentPage = $map['CurrentPage'];
        }

        if (isset($map['Dealed'])) {
            $model->dealed = $map['Dealed'];
        }

        if (isset($map['EventIds'])) {
            $model->eventIds = $map['EventIds'];
        }

        if (isset($map['EventName'])) {
            $model->eventName = $map['EventName'];
        }

        if (isset($map['From'])) {
            $model->from = $map['From'];
        }

        if (isset($map['GmtEventEndTs'])) {
            $model->gmtEventEndTs = $map['GmtEventEndTs'];
        }

        if (isset($map['GmtEventStartTs'])) {
            $model->gmtEventStartTs = $map['GmtEventStartTs'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['Level'])) {
            $model->level = $map['Level'];
        }

        if (isset($map['Operation'])) {
            $model->operation = $map['Operation'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ProcessName'])) {
            $model->processName = $map['ProcessName'];
        }

        if (isset($map['Remark'])) {
            $model->remark = $map['Remark'];
        }

        if (isset($map['StatusList'])) {
            $model->statusList = $map['StatusList'];
        }

        if (isset($map['Tag'])) {
            $model->tag = $map['Tag'];
        }

        if (isset($map['TimeBegin'])) {
            $model->timeBegin = $map['TimeBegin'];
        }

        if (isset($map['TimeEnd'])) {
            $model->timeEnd = $map['TimeEnd'];
        }

        if (isset($map['Uuid'])) {
            $model->uuid = $map['Uuid'];
        }

        if (isset($map['Uuids'])) {
            $model->uuids = $map['Uuids'];
        }

        return $model;
    }
}
