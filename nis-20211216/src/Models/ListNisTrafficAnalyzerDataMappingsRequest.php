<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Nis\V20211216\Models;

use AlibabaCloud\Dara\Model;

class ListNisTrafficAnalyzerDataMappingsRequest extends Model
{
    /**
     * @var string
     */
    public $dataSourceId;

    /**
     * @var string
     */
    public $dataSourceRegionId;

    /**
     * @var string
     */
    public $dataSourceType;

    /**
     * @var string
     */
    public $mappingId;

    /**
     * @var string
     */
    public $mappingName;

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
    public $status;

    /**
     * @var string
     */
    public $trafficAnalyzerId;
    protected $_name = [
        'dataSourceId' => 'DataSourceId',
        'dataSourceRegionId' => 'DataSourceRegionId',
        'dataSourceType' => 'DataSourceType',
        'mappingId' => 'MappingId',
        'mappingName' => 'MappingName',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'status' => 'Status',
        'trafficAnalyzerId' => 'TrafficAnalyzerId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dataSourceId) {
            $res['DataSourceId'] = $this->dataSourceId;
        }

        if (null !== $this->dataSourceRegionId) {
            $res['DataSourceRegionId'] = $this->dataSourceRegionId;
        }

        if (null !== $this->dataSourceType) {
            $res['DataSourceType'] = $this->dataSourceType;
        }

        if (null !== $this->mappingId) {
            $res['MappingId'] = $this->mappingId;
        }

        if (null !== $this->mappingName) {
            $res['MappingName'] = $this->mappingName;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->trafficAnalyzerId) {
            $res['TrafficAnalyzerId'] = $this->trafficAnalyzerId;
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
        if (isset($map['DataSourceId'])) {
            $model->dataSourceId = $map['DataSourceId'];
        }

        if (isset($map['DataSourceRegionId'])) {
            $model->dataSourceRegionId = $map['DataSourceRegionId'];
        }

        if (isset($map['DataSourceType'])) {
            $model->dataSourceType = $map['DataSourceType'];
        }

        if (isset($map['MappingId'])) {
            $model->mappingId = $map['MappingId'];
        }

        if (isset($map['MappingName'])) {
            $model->mappingName = $map['MappingName'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TrafficAnalyzerId'])) {
            $model->trafficAnalyzerId = $map['TrafficAnalyzerId'];
        }

        return $model;
    }
}
