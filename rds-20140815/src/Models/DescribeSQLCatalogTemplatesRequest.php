<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Rds\V20140815\Models;

use AlibabaCloud\Dara\Model;

class DescribeSQLCatalogTemplatesRequest extends Model
{
    /**
     * @var string
     */
    public $DBInstanceId;

    /**
     * @var string
     */
    public $databaseName;

    /**
     * @var string
     */
    public $endTime;

    /**
     * @var bool
     */
    public $includeSQL;

    /**
     * @var bool
     */
    public $includeTrend;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $SQLType;

    /**
     * @var string
     */
    public $sortBy;

    /**
     * @var string
     */
    public $sortOrder;

    /**
     * @var string
     */
    public $startTime;

    /**
     * @var string
     */
    public $tableKeyword;

    /**
     * @var string
     */
    public $timeBucketInterval;

    /**
     * @var bool
     */
    public $windowAnalysis;
    protected $_name = [
        'DBInstanceId' => 'DBInstanceId',
        'databaseName' => 'DatabaseName',
        'endTime' => 'EndTime',
        'includeSQL' => 'IncludeSQL',
        'includeTrend' => 'IncludeTrend',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'regionId' => 'RegionId',
        'SQLType' => 'SQLType',
        'sortBy' => 'SortBy',
        'sortOrder' => 'SortOrder',
        'startTime' => 'StartTime',
        'tableKeyword' => 'TableKeyword',
        'timeBucketInterval' => 'TimeBucketInterval',
        'windowAnalysis' => 'WindowAnalysis',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->DBInstanceId) {
            $res['DBInstanceId'] = $this->DBInstanceId;
        }

        if (null !== $this->databaseName) {
            $res['DatabaseName'] = $this->databaseName;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->includeSQL) {
            $res['IncludeSQL'] = $this->includeSQL;
        }

        if (null !== $this->includeTrend) {
            $res['IncludeTrend'] = $this->includeTrend;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->SQLType) {
            $res['SQLType'] = $this->SQLType;
        }

        if (null !== $this->sortBy) {
            $res['SortBy'] = $this->sortBy;
        }

        if (null !== $this->sortOrder) {
            $res['SortOrder'] = $this->sortOrder;
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->tableKeyword) {
            $res['TableKeyword'] = $this->tableKeyword;
        }

        if (null !== $this->timeBucketInterval) {
            $res['TimeBucketInterval'] = $this->timeBucketInterval;
        }

        if (null !== $this->windowAnalysis) {
            $res['WindowAnalysis'] = $this->windowAnalysis;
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
        if (isset($map['DBInstanceId'])) {
            $model->DBInstanceId = $map['DBInstanceId'];
        }

        if (isset($map['DatabaseName'])) {
            $model->databaseName = $map['DatabaseName'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['IncludeSQL'])) {
            $model->includeSQL = $map['IncludeSQL'];
        }

        if (isset($map['IncludeTrend'])) {
            $model->includeTrend = $map['IncludeTrend'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['SQLType'])) {
            $model->SQLType = $map['SQLType'];
        }

        if (isset($map['SortBy'])) {
            $model->sortBy = $map['SortBy'];
        }

        if (isset($map['SortOrder'])) {
            $model->sortOrder = $map['SortOrder'];
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['TableKeyword'])) {
            $model->tableKeyword = $map['TableKeyword'];
        }

        if (isset($map['TimeBucketInterval'])) {
            $model->timeBucketInterval = $map['TimeBucketInterval'];
        }

        if (isset($map['WindowAnalysis'])) {
            $model->windowAnalysis = $map['WindowAnalysis'];
        }

        return $model;
    }
}
