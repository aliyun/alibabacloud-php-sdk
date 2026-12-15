<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Cloudsiem\V20241212\Models;

use AlibabaCloud\Dara\Model;

class CreateDataConnectorRequest extends Model
{
    /**
     * @var string
     */
    public $authConfigId;

    /**
     * @var string
     */
    public $authConfigProduct;

    /**
     * @var string
     */
    public $authConfigVendor;

    /**
     * @var string
     */
    public $dataConnectorConfig;

    /**
     * @var string
     */
    public $dataConnectorStatus;

    /**
     * @var string
     */
    public $dataConnectorType;

    /**
     * @var string
     */
    public $destDataSourceId;

    /**
     * @var string
     */
    public $lang;

    /**
     * @var string
     */
    public $logProjectName;

    /**
     * @var string
     */
    public $logRegionId;

    /**
     * @var string
     */
    public $logStoreName;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var int
     */
    public $roleFor;

    /**
     * @var string
     */
    public $srcDataType;
    protected $_name = [
        'authConfigId' => 'AuthConfigId',
        'authConfigProduct' => 'AuthConfigProduct',
        'authConfigVendor' => 'AuthConfigVendor',
        'dataConnectorConfig' => 'DataConnectorConfig',
        'dataConnectorStatus' => 'DataConnectorStatus',
        'dataConnectorType' => 'DataConnectorType',
        'destDataSourceId' => 'DestDataSourceId',
        'lang' => 'Lang',
        'logProjectName' => 'LogProjectName',
        'logRegionId' => 'LogRegionId',
        'logStoreName' => 'LogStoreName',
        'regionId' => 'RegionId',
        'roleFor' => 'RoleFor',
        'srcDataType' => 'SrcDataType',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authConfigId) {
            $res['AuthConfigId'] = $this->authConfigId;
        }

        if (null !== $this->authConfigProduct) {
            $res['AuthConfigProduct'] = $this->authConfigProduct;
        }

        if (null !== $this->authConfigVendor) {
            $res['AuthConfigVendor'] = $this->authConfigVendor;
        }

        if (null !== $this->dataConnectorConfig) {
            $res['DataConnectorConfig'] = $this->dataConnectorConfig;
        }

        if (null !== $this->dataConnectorStatus) {
            $res['DataConnectorStatus'] = $this->dataConnectorStatus;
        }

        if (null !== $this->dataConnectorType) {
            $res['DataConnectorType'] = $this->dataConnectorType;
        }

        if (null !== $this->destDataSourceId) {
            $res['DestDataSourceId'] = $this->destDataSourceId;
        }

        if (null !== $this->lang) {
            $res['Lang'] = $this->lang;
        }

        if (null !== $this->logProjectName) {
            $res['LogProjectName'] = $this->logProjectName;
        }

        if (null !== $this->logRegionId) {
            $res['LogRegionId'] = $this->logRegionId;
        }

        if (null !== $this->logStoreName) {
            $res['LogStoreName'] = $this->logStoreName;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->roleFor) {
            $res['RoleFor'] = $this->roleFor;
        }

        if (null !== $this->srcDataType) {
            $res['SrcDataType'] = $this->srcDataType;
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
        if (isset($map['AuthConfigId'])) {
            $model->authConfigId = $map['AuthConfigId'];
        }

        if (isset($map['AuthConfigProduct'])) {
            $model->authConfigProduct = $map['AuthConfigProduct'];
        }

        if (isset($map['AuthConfigVendor'])) {
            $model->authConfigVendor = $map['AuthConfigVendor'];
        }

        if (isset($map['DataConnectorConfig'])) {
            $model->dataConnectorConfig = $map['DataConnectorConfig'];
        }

        if (isset($map['DataConnectorStatus'])) {
            $model->dataConnectorStatus = $map['DataConnectorStatus'];
        }

        if (isset($map['DataConnectorType'])) {
            $model->dataConnectorType = $map['DataConnectorType'];
        }

        if (isset($map['DestDataSourceId'])) {
            $model->destDataSourceId = $map['DestDataSourceId'];
        }

        if (isset($map['Lang'])) {
            $model->lang = $map['Lang'];
        }

        if (isset($map['LogProjectName'])) {
            $model->logProjectName = $map['LogProjectName'];
        }

        if (isset($map['LogRegionId'])) {
            $model->logRegionId = $map['LogRegionId'];
        }

        if (isset($map['LogStoreName'])) {
            $model->logStoreName = $map['LogStoreName'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['RoleFor'])) {
            $model->roleFor = $map['RoleFor'];
        }

        if (isset($map['SrcDataType'])) {
            $model->srcDataType = $map['SrcDataType'];
        }

        return $model;
    }
}
