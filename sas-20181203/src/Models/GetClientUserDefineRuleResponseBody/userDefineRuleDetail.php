<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models\GetClientUserDefineRuleResponseBody;

use AlibabaCloud\Dara\Model;

class userDefineRuleDetail extends Model
{
    /**
     * @var string
     */
    public $actionType;

    /**
     * @var string
     */
    public $cmdline;

    /**
     * @var string
     */
    public $direction;

    /**
     * @var string
     */
    public $domain;

    /**
     * @var string
     */
    public $filePath;

    /**
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $gmtModified;

    /**
     * @var string
     */
    public $IP;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $md5List;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $newFilePath;

    /**
     * @var string
     */
    public $parentCmdline;

    /**
     * @var string
     */
    public $parentProcPath;

    /**
     * @var string
     */
    public $platform;

    /**
     * @var int
     */
    public $port;

    /**
     * @var string
     */
    public $portStr;

    /**
     * @var string
     */
    public $procPath;

    /**
     * @var string
     */
    public $registryContent;

    /**
     * @var string
     */
    public $registryKey;

    /**
     * @var int
     */
    public $type;
    protected $_name = [
        'actionType' => 'ActionType',
        'cmdline' => 'Cmdline',
        'direction' => 'Direction',
        'domain' => 'Domain',
        'filePath' => 'FilePath',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'IP' => 'IP',
        'id' => 'Id',
        'md5List' => 'Md5List',
        'name' => 'Name',
        'newFilePath' => 'NewFilePath',
        'parentCmdline' => 'ParentCmdline',
        'parentProcPath' => 'ParentProcPath',
        'platform' => 'Platform',
        'port' => 'Port',
        'portStr' => 'PortStr',
        'procPath' => 'ProcPath',
        'registryContent' => 'RegistryContent',
        'registryKey' => 'RegistryKey',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->actionType) {
            $res['ActionType'] = $this->actionType;
        }

        if (null !== $this->cmdline) {
            $res['Cmdline'] = $this->cmdline;
        }

        if (null !== $this->direction) {
            $res['Direction'] = $this->direction;
        }

        if (null !== $this->domain) {
            $res['Domain'] = $this->domain;
        }

        if (null !== $this->filePath) {
            $res['FilePath'] = $this->filePath;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->IP) {
            $res['IP'] = $this->IP;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->md5List) {
            $res['Md5List'] = $this->md5List;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->newFilePath) {
            $res['NewFilePath'] = $this->newFilePath;
        }

        if (null !== $this->parentCmdline) {
            $res['ParentCmdline'] = $this->parentCmdline;
        }

        if (null !== $this->parentProcPath) {
            $res['ParentProcPath'] = $this->parentProcPath;
        }

        if (null !== $this->platform) {
            $res['Platform'] = $this->platform;
        }

        if (null !== $this->port) {
            $res['Port'] = $this->port;
        }

        if (null !== $this->portStr) {
            $res['PortStr'] = $this->portStr;
        }

        if (null !== $this->procPath) {
            $res['ProcPath'] = $this->procPath;
        }

        if (null !== $this->registryContent) {
            $res['RegistryContent'] = $this->registryContent;
        }

        if (null !== $this->registryKey) {
            $res['RegistryKey'] = $this->registryKey;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['ActionType'])) {
            $model->actionType = $map['ActionType'];
        }

        if (isset($map['Cmdline'])) {
            $model->cmdline = $map['Cmdline'];
        }

        if (isset($map['Direction'])) {
            $model->direction = $map['Direction'];
        }

        if (isset($map['Domain'])) {
            $model->domain = $map['Domain'];
        }

        if (isset($map['FilePath'])) {
            $model->filePath = $map['FilePath'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['IP'])) {
            $model->IP = $map['IP'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Md5List'])) {
            $model->md5List = $map['Md5List'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NewFilePath'])) {
            $model->newFilePath = $map['NewFilePath'];
        }

        if (isset($map['ParentCmdline'])) {
            $model->parentCmdline = $map['ParentCmdline'];
        }

        if (isset($map['ParentProcPath'])) {
            $model->parentProcPath = $map['ParentProcPath'];
        }

        if (isset($map['Platform'])) {
            $model->platform = $map['Platform'];
        }

        if (isset($map['Port'])) {
            $model->port = $map['Port'];
        }

        if (isset($map['PortStr'])) {
            $model->portStr = $map['PortStr'];
        }

        if (isset($map['ProcPath'])) {
            $model->procPath = $map['ProcPath'];
        }

        if (isset($map['RegistryContent'])) {
            $model->registryContent = $map['RegistryContent'];
        }

        if (isset($map['RegistryKey'])) {
            $model->registryKey = $map['RegistryKey'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
