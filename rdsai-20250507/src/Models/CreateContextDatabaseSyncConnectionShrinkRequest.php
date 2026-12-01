<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class CreateContextDatabaseSyncConnectionShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $authKind;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $displayName;

    /**
     * @var string
     */
    public $egressAllowlistShrink;

    /**
     * @var string
     */
    public $pluginId;

    /**
     * @var string
     */
    public $sourceDomain;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'authKind' => 'AuthKind',
        'clientToken' => 'ClientToken',
        'displayName' => 'DisplayName',
        'egressAllowlistShrink' => 'EgressAllowlist',
        'pluginId' => 'PluginId',
        'sourceDomain' => 'SourceDomain',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authKind) {
            $res['AuthKind'] = $this->authKind;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->displayName) {
            $res['DisplayName'] = $this->displayName;
        }

        if (null !== $this->egressAllowlistShrink) {
            $res['EgressAllowlist'] = $this->egressAllowlistShrink;
        }

        if (null !== $this->pluginId) {
            $res['PluginId'] = $this->pluginId;
        }

        if (null !== $this->sourceDomain) {
            $res['SourceDomain'] = $this->sourceDomain;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['AuthKind'])) {
            $model->authKind = $map['AuthKind'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['DisplayName'])) {
            $model->displayName = $map['DisplayName'];
        }

        if (isset($map['EgressAllowlist'])) {
            $model->egressAllowlistShrink = $map['EgressAllowlist'];
        }

        if (isset($map['PluginId'])) {
            $model->pluginId = $map['PluginId'];
        }

        if (isset($map['SourceDomain'])) {
            $model->sourceDomain = $map['SourceDomain'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
