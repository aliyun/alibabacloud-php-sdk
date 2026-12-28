<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class ModifyPostPayModuleSwitchShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var bool
     */
    public $dryRun;

    /**
     * @var string
     */
    public $edrModuleSwitchShrink;

    /**
     * @var bool
     */
    public $freeTrial;

    /**
     * @var int
     */
    public $postPaidHostAutoBind;

    /**
     * @var int
     */
    public $postPaidHostAutoBindVersion;

    /**
     * @var string
     */
    public $postPayInstanceId;

    /**
     * @var string
     */
    public $postPayModuleSwitch;

    /**
     * @var string
     */
    public $postPayModuleSwitchObjShrink;

    /**
     * @var int
     */
    public $resourceDirectoryAccountId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'dryRun' => 'DryRun',
        'edrModuleSwitchShrink' => 'EdrModuleSwitch',
        'freeTrial' => 'FreeTrial',
        'postPaidHostAutoBind' => 'PostPaidHostAutoBind',
        'postPaidHostAutoBindVersion' => 'PostPaidHostAutoBindVersion',
        'postPayInstanceId' => 'PostPayInstanceId',
        'postPayModuleSwitch' => 'PostPayModuleSwitch',
        'postPayModuleSwitchObjShrink' => 'PostPayModuleSwitchObj',
        'resourceDirectoryAccountId' => 'ResourceDirectoryAccountId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->dryRun) {
            $res['DryRun'] = $this->dryRun;
        }

        if (null !== $this->edrModuleSwitchShrink) {
            $res['EdrModuleSwitch'] = $this->edrModuleSwitchShrink;
        }

        if (null !== $this->freeTrial) {
            $res['FreeTrial'] = $this->freeTrial;
        }

        if (null !== $this->postPaidHostAutoBind) {
            $res['PostPaidHostAutoBind'] = $this->postPaidHostAutoBind;
        }

        if (null !== $this->postPaidHostAutoBindVersion) {
            $res['PostPaidHostAutoBindVersion'] = $this->postPaidHostAutoBindVersion;
        }

        if (null !== $this->postPayInstanceId) {
            $res['PostPayInstanceId'] = $this->postPayInstanceId;
        }

        if (null !== $this->postPayModuleSwitch) {
            $res['PostPayModuleSwitch'] = $this->postPayModuleSwitch;
        }

        if (null !== $this->postPayModuleSwitchObjShrink) {
            $res['PostPayModuleSwitchObj'] = $this->postPayModuleSwitchObjShrink;
        }

        if (null !== $this->resourceDirectoryAccountId) {
            $res['ResourceDirectoryAccountId'] = $this->resourceDirectoryAccountId;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DryRun'])) {
            $model->dryRun = $map['DryRun'];
        }

        if (isset($map['EdrModuleSwitch'])) {
            $model->edrModuleSwitchShrink = $map['EdrModuleSwitch'];
        }

        if (isset($map['FreeTrial'])) {
            $model->freeTrial = $map['FreeTrial'];
        }

        if (isset($map['PostPaidHostAutoBind'])) {
            $model->postPaidHostAutoBind = $map['PostPaidHostAutoBind'];
        }

        if (isset($map['PostPaidHostAutoBindVersion'])) {
            $model->postPaidHostAutoBindVersion = $map['PostPaidHostAutoBindVersion'];
        }

        if (isset($map['PostPayInstanceId'])) {
            $model->postPayInstanceId = $map['PostPayInstanceId'];
        }

        if (isset($map['PostPayModuleSwitch'])) {
            $model->postPayModuleSwitch = $map['PostPayModuleSwitch'];
        }

        if (isset($map['PostPayModuleSwitchObj'])) {
            $model->postPayModuleSwitchObjShrink = $map['PostPayModuleSwitchObj'];
        }

        if (isset($map['ResourceDirectoryAccountId'])) {
            $model->resourceDirectoryAccountId = $map['ResourceDirectoryAccountId'];
        }

        return $model;
    }
}
