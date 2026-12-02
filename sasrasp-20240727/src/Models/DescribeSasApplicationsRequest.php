<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\SasRasp\V20240727\Models;

use AlibabaCloud\Dara\Model;

class DescribeSasApplicationsRequest extends Model
{
    /**
     * @var string
     */
    public $applicationName;

    /**
     * @var bool
     */
    public $excludeHasIpTask;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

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
    public $protectionMode;

    /**
     * @var bool
     */
    public $protectionSwitch;

    /**
     * @var string
     */
    public $raspType;

    /**
     * @var string
     */
    public $sortField;

    /**
     * @var string
     */
    public $sortOrder;
    protected $_name = [
        'applicationName' => 'ApplicationName',
        'excludeHasIpTask' => 'ExcludeHasIpTask',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'protectionMode' => 'ProtectionMode',
        'protectionSwitch' => 'ProtectionSwitch',
        'raspType' => 'RaspType',
        'sortField' => 'SortField',
        'sortOrder' => 'SortOrder',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->applicationName) {
            $res['ApplicationName'] = $this->applicationName;
        }

        if (null !== $this->excludeHasIpTask) {
            $res['ExcludeHasIpTask'] = $this->excludeHasIpTask;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->protectionMode) {
            $res['ProtectionMode'] = $this->protectionMode;
        }

        if (null !== $this->protectionSwitch) {
            $res['ProtectionSwitch'] = $this->protectionSwitch;
        }

        if (null !== $this->raspType) {
            $res['RaspType'] = $this->raspType;
        }

        if (null !== $this->sortField) {
            $res['SortField'] = $this->sortField;
        }

        if (null !== $this->sortOrder) {
            $res['SortOrder'] = $this->sortOrder;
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
        if (isset($map['ApplicationName'])) {
            $model->applicationName = $map['ApplicationName'];
        }

        if (isset($map['ExcludeHasIpTask'])) {
            $model->excludeHasIpTask = $map['ExcludeHasIpTask'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ProtectionMode'])) {
            $model->protectionMode = $map['ProtectionMode'];
        }

        if (isset($map['ProtectionSwitch'])) {
            $model->protectionSwitch = $map['ProtectionSwitch'];
        }

        if (isset($map['RaspType'])) {
            $model->raspType = $map['RaspType'];
        }

        if (isset($map['SortField'])) {
            $model->sortField = $map['SortField'];
        }

        if (isset($map['SortOrder'])) {
            $model->sortOrder = $map['SortOrder'];
        }

        return $model;
    }
}
