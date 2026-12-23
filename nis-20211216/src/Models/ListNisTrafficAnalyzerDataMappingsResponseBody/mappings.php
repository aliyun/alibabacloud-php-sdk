<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Nis\V20211216\Models\ListNisTrafficAnalyzerDataMappingsResponseBody;

use AlibabaCloud\Dara\Model;

class mappings extends Model
{
    /**
     * @var string
     */
    public $creationTime;

    /**
     * @var string
     */
    public $dataSourceId;

    /**
     * @var string
     */
    public $dataSourceOwnerId;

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
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $trafficAnalyzerId;
    protected $_name = [
        'creationTime' => 'CreationTime',
        'dataSourceId' => 'DataSourceId',
        'dataSourceOwnerId' => 'DataSourceOwnerId',
        'dataSourceRegionId' => 'DataSourceRegionId',
        'dataSourceType' => 'DataSourceType',
        'mappingId' => 'MappingId',
        'mappingName' => 'MappingName',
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
        if (null !== $this->creationTime) {
            $res['CreationTime'] = $this->creationTime;
        }

        if (null !== $this->dataSourceId) {
            $res['DataSourceId'] = $this->dataSourceId;
        }

        if (null !== $this->dataSourceOwnerId) {
            $res['DataSourceOwnerId'] = $this->dataSourceOwnerId;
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
        if (isset($map['CreationTime'])) {
            $model->creationTime = $map['CreationTime'];
        }

        if (isset($map['DataSourceId'])) {
            $model->dataSourceId = $map['DataSourceId'];
        }

        if (isset($map['DataSourceOwnerId'])) {
            $model->dataSourceOwnerId = $map['DataSourceOwnerId'];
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

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TrafficAnalyzerId'])) {
            $model->trafficAnalyzerId = $map['TrafficAnalyzerId'];
        }

        return $model;
    }
}
