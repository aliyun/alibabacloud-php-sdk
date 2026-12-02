<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Hdr\V20170925\Models;

use AlibabaCloud\Dara\Model;

class DescribeProtectionGroupsRequest extends Model
{
    /**
     * @var string
     */
    public $directions;

    /**
     * @var string
     */
    public $groupId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $remoteCloudId;

    /**
     * @var string
     */
    public $replicationTypes;

    /**
     * @var string
     */
    public $sitePairId;

    /**
     * @var string
     */
    public $sitePairTypes;

    /**
     * @var string
     */
    public $statuses;
    protected $_name = [
        'directions' => 'Directions',
        'groupId' => 'GroupId',
        'name' => 'Name',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'remoteCloudId' => 'RemoteCloudId',
        'replicationTypes' => 'ReplicationTypes',
        'sitePairId' => 'SitePairId',
        'sitePairTypes' => 'SitePairTypes',
        'statuses' => 'Statuses',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->directions) {
            $res['Directions'] = $this->directions;
        }

        if (null !== $this->groupId) {
            $res['GroupId'] = $this->groupId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->remoteCloudId) {
            $res['RemoteCloudId'] = $this->remoteCloudId;
        }

        if (null !== $this->replicationTypes) {
            $res['ReplicationTypes'] = $this->replicationTypes;
        }

        if (null !== $this->sitePairId) {
            $res['SitePairId'] = $this->sitePairId;
        }

        if (null !== $this->sitePairTypes) {
            $res['SitePairTypes'] = $this->sitePairTypes;
        }

        if (null !== $this->statuses) {
            $res['Statuses'] = $this->statuses;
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
        if (isset($map['Directions'])) {
            $model->directions = $map['Directions'];
        }

        if (isset($map['GroupId'])) {
            $model->groupId = $map['GroupId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['RemoteCloudId'])) {
            $model->remoteCloudId = $map['RemoteCloudId'];
        }

        if (isset($map['ReplicationTypes'])) {
            $model->replicationTypes = $map['ReplicationTypes'];
        }

        if (isset($map['SitePairId'])) {
            $model->sitePairId = $map['SitePairId'];
        }

        if (isset($map['SitePairTypes'])) {
            $model->sitePairTypes = $map['SitePairTypes'];
        }

        if (isset($map['Statuses'])) {
            $model->statuses = $map['Statuses'];
        }

        return $model;
    }
}
