<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Nis\V20211216\Models;

use AlibabaCloud\Dara\Model;

class AddNisTrafficAnalyzerDataMappingRequest extends Model
{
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
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $mappingName;

    /**
     * @var string
     */
    public $trafficAnalyzerId;
    protected $_name = [
        'dataSourceId' => 'DataSourceId',
        'dataSourceOwnerId' => 'DataSourceOwnerId',
        'dataSourceRegionId' => 'DataSourceRegionId',
        'dataSourceType' => 'DataSourceType',
        'dryRun' => 'DryRun',
        'mappingName' => 'MappingName',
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

        if (null !== $this->dataSourceOwnerId) {
            $res['DataSourceOwnerId'] = $this->dataSourceOwnerId;
        }

        if (null !== $this->dataSourceRegionId) {
            $res['DataSourceRegionId'] = $this->dataSourceRegionId;
        }

        if (null !== $this->dataSourceType) {
            $res['DataSourceType'] = $this->dataSourceType;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->mappingName) {
            $res['MappingName'] = $this->mappingName;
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

        if (isset($map['DataSourceOwnerId'])) {
            $model->dataSourceOwnerId = $map['DataSourceOwnerId'];
        }

        if (isset($map['DataSourceRegionId'])) {
            $model->dataSourceRegionId = $map['DataSourceRegionId'];
        }

        if (isset($map['DataSourceType'])) {
            $model->dataSourceType = $map['DataSourceType'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['MappingName'])) {
            $model->mappingName = $map['MappingName'];
        }

        if (isset($map['TrafficAnalyzerId'])) {
            $model->trafficAnalyzerId = $map['TrafficAnalyzerId'];
        }

        return $model;
    }
}
