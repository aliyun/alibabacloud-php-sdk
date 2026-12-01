<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeKBSyncLinkAttributeResponseBody\config;

class DescribeKBSyncLinkAttributeResponseBody extends Model
{
    /**
     * @var string
     */
    public $clientId;

    /**
     * @var config
     */
    public $config;

    /**
     * @var string
     */
    public $creationTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $imPlatform;

    /**
     * @var string
     */
    public $linkId;

    /**
     * @var string
     */
    public $linkName;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $selectionMode;

    /**
     * @var string
     */
    public $selectionRules;

    /**
     * @var string
     */
    public $sourceConfig;

    /**
     * @var bool
     */
    public $sourceDeleteSyncEnabled;

    /**
     * @var string
     */
    public $sourceDir;

    /**
     * @var string
     */
    public $sourceType;

    /**
     * @var int
     */
    public $syncIntervalMinutes;

    /**
     * @var string
     */
    public $syncStatus;
    protected $_name = [
        'clientId' => 'ClientId',
        'config' => 'Config',
        'creationTime' => 'CreationTime',
        'description' => 'Description',
        'imPlatform' => 'ImPlatform',
        'linkId' => 'LinkId',
        'linkName' => 'LinkName',
        'requestId' => 'RequestId',
        'selectionMode' => 'SelectionMode',
        'selectionRules' => 'SelectionRules',
        'sourceConfig' => 'SourceConfig',
        'sourceDeleteSyncEnabled' => 'SourceDeleteSyncEnabled',
        'sourceDir' => 'SourceDir',
        'sourceType' => 'SourceType',
        'syncIntervalMinutes' => 'SyncIntervalMinutes',
        'syncStatus' => 'SyncStatus',
    ];

    public function validate()
    {
        if (null !== $this->config) {
            $this->config->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientId) {
            $res['ClientId'] = $this->clientId;
        }

        if (null !== $this->config) {
            $res['Config'] = null !== $this->config ? $this->config->toArray($noStream) : $this->config;
        }

        if (null !== $this->creationTime) {
            $res['CreationTime'] = $this->creationTime;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->imPlatform) {
            $res['ImPlatform'] = $this->imPlatform;
        }

        if (null !== $this->linkId) {
            $res['LinkId'] = $this->linkId;
        }

        if (null !== $this->linkName) {
            $res['LinkName'] = $this->linkName;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->selectionMode) {
            $res['SelectionMode'] = $this->selectionMode;
        }

        if (null !== $this->selectionRules) {
            $res['SelectionRules'] = $this->selectionRules;
        }

        if (null !== $this->sourceConfig) {
            $res['SourceConfig'] = $this->sourceConfig;
        }

        if (null !== $this->sourceDeleteSyncEnabled) {
            $res['SourceDeleteSyncEnabled'] = $this->sourceDeleteSyncEnabled;
        }

        if (null !== $this->sourceDir) {
            $res['SourceDir'] = $this->sourceDir;
        }

        if (null !== $this->sourceType) {
            $res['SourceType'] = $this->sourceType;
        }

        if (null !== $this->syncIntervalMinutes) {
            $res['SyncIntervalMinutes'] = $this->syncIntervalMinutes;
        }

        if (null !== $this->syncStatus) {
            $res['SyncStatus'] = $this->syncStatus;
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
        if (isset($map['ClientId'])) {
            $model->clientId = $map['ClientId'];
        }

        if (isset($map['Config'])) {
            $model->config = config::fromMap($map['Config']);
        }

        if (isset($map['CreationTime'])) {
            $model->creationTime = $map['CreationTime'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['ImPlatform'])) {
            $model->imPlatform = $map['ImPlatform'];
        }

        if (isset($map['LinkId'])) {
            $model->linkId = $map['LinkId'];
        }

        if (isset($map['LinkName'])) {
            $model->linkName = $map['LinkName'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['SelectionMode'])) {
            $model->selectionMode = $map['SelectionMode'];
        }

        if (isset($map['SelectionRules'])) {
            $model->selectionRules = $map['SelectionRules'];
        }

        if (isset($map['SourceConfig'])) {
            $model->sourceConfig = $map['SourceConfig'];
        }

        if (isset($map['SourceDeleteSyncEnabled'])) {
            $model->sourceDeleteSyncEnabled = $map['SourceDeleteSyncEnabled'];
        }

        if (isset($map['SourceDir'])) {
            $model->sourceDir = $map['SourceDir'];
        }

        if (isset($map['SourceType'])) {
            $model->sourceType = $map['SourceType'];
        }

        if (isset($map['SyncIntervalMinutes'])) {
            $model->syncIntervalMinutes = $map['SyncIntervalMinutes'];
        }

        if (isset($map['SyncStatus'])) {
            $model->syncStatus = $map['SyncStatus'];
        }

        return $model;
    }
}
