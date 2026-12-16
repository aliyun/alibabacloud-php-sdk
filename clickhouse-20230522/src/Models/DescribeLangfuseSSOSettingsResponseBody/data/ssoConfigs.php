<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Clickhouse\V20230522\Models\DescribeLangfuseSSOSettingsResponseBody\data;

use AlibabaCloud\Dara\Model;

class ssoConfigs extends Model
{
    /**
     * @var string
     */
    public $authAllowAccountLinking;

    /**
     * @var string
     */
    public $authChecks;

    /**
     * @var string
     */
    public $authDomainsWithSSOEnforcement;

    /**
     * @var string
     */
    public $authType;

    /**
     * @var string
     */
    public $authUrl;

    /**
     * @var string
     */
    public $clientAuthMethod;

    /**
     * @var string
     */
    public $clientID;

    /**
     * @var string
     */
    public $emailClaim;

    /**
     * @var string
     */
    public $enableSSOAuth;

    /**
     * @var string
     */
    public $idToken;

    /**
     * @var string
     */
    public $issuer;

    /**
     * @var string
     */
    public $nameClaim;

    /**
     * @var string
     */
    public $scope;

    /**
     * @var string
     */
    public $ssoConfigId;

    /**
     * @var string
     */
    public $ssoConfigName;

    /**
     * @var string
     */
    public $subClaim;

    /**
     * @var string
     */
    public $tokenUrl;

    /**
     * @var string
     */
    public $userInfoUrl;
    protected $_name = [
        'authAllowAccountLinking' => 'AuthAllowAccountLinking',
        'authChecks' => 'AuthChecks',
        'authDomainsWithSSOEnforcement' => 'AuthDomainsWithSSOEnforcement',
        'authType' => 'AuthType',
        'authUrl' => 'AuthUrl',
        'clientAuthMethod' => 'ClientAuthMethod',
        'clientID' => 'ClientID',
        'emailClaim' => 'EmailClaim',
        'enableSSOAuth' => 'EnableSSOAuth',
        'idToken' => 'IdToken',
        'issuer' => 'Issuer',
        'nameClaim' => 'NameClaim',
        'scope' => 'Scope',
        'ssoConfigId' => 'SsoConfigId',
        'ssoConfigName' => 'SsoConfigName',
        'subClaim' => 'SubClaim',
        'tokenUrl' => 'TokenUrl',
        'userInfoUrl' => 'UserInfoUrl',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authAllowAccountLinking) {
            $res['AuthAllowAccountLinking'] = $this->authAllowAccountLinking;
        }

        if (null !== $this->authChecks) {
            $res['AuthChecks'] = $this->authChecks;
        }

        if (null !== $this->authDomainsWithSSOEnforcement) {
            $res['AuthDomainsWithSSOEnforcement'] = $this->authDomainsWithSSOEnforcement;
        }

        if (null !== $this->authType) {
            $res['AuthType'] = $this->authType;
        }

        if (null !== $this->authUrl) {
            $res['AuthUrl'] = $this->authUrl;
        }

        if (null !== $this->clientAuthMethod) {
            $res['ClientAuthMethod'] = $this->clientAuthMethod;
        }

        if (null !== $this->clientID) {
            $res['ClientID'] = $this->clientID;
        }

        if (null !== $this->emailClaim) {
            $res['EmailClaim'] = $this->emailClaim;
        }

        if (null !== $this->enableSSOAuth) {
            $res['EnableSSOAuth'] = $this->enableSSOAuth;
        }

        if (null !== $this->idToken) {
            $res['IdToken'] = $this->idToken;
        }

        if (null !== $this->issuer) {
            $res['Issuer'] = $this->issuer;
        }

        if (null !== $this->nameClaim) {
            $res['NameClaim'] = $this->nameClaim;
        }

        if (null !== $this->scope) {
            $res['Scope'] = $this->scope;
        }

        if (null !== $this->ssoConfigId) {
            $res['SsoConfigId'] = $this->ssoConfigId;
        }

        if (null !== $this->ssoConfigName) {
            $res['SsoConfigName'] = $this->ssoConfigName;
        }

        if (null !== $this->subClaim) {
            $res['SubClaim'] = $this->subClaim;
        }

        if (null !== $this->tokenUrl) {
            $res['TokenUrl'] = $this->tokenUrl;
        }

        if (null !== $this->userInfoUrl) {
            $res['UserInfoUrl'] = $this->userInfoUrl;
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
        if (isset($map['AuthAllowAccountLinking'])) {
            $model->authAllowAccountLinking = $map['AuthAllowAccountLinking'];
        }

        if (isset($map['AuthChecks'])) {
            $model->authChecks = $map['AuthChecks'];
        }

        if (isset($map['AuthDomainsWithSSOEnforcement'])) {
            $model->authDomainsWithSSOEnforcement = $map['AuthDomainsWithSSOEnforcement'];
        }

        if (isset($map['AuthType'])) {
            $model->authType = $map['AuthType'];
        }

        if (isset($map['AuthUrl'])) {
            $model->authUrl = $map['AuthUrl'];
        }

        if (isset($map['ClientAuthMethod'])) {
            $model->clientAuthMethod = $map['ClientAuthMethod'];
        }

        if (isset($map['ClientID'])) {
            $model->clientID = $map['ClientID'];
        }

        if (isset($map['EmailClaim'])) {
            $model->emailClaim = $map['EmailClaim'];
        }

        if (isset($map['EnableSSOAuth'])) {
            $model->enableSSOAuth = $map['EnableSSOAuth'];
        }

        if (isset($map['IdToken'])) {
            $model->idToken = $map['IdToken'];
        }

        if (isset($map['Issuer'])) {
            $model->issuer = $map['Issuer'];
        }

        if (isset($map['NameClaim'])) {
            $model->nameClaim = $map['NameClaim'];
        }

        if (isset($map['Scope'])) {
            $model->scope = $map['Scope'];
        }

        if (isset($map['SsoConfigId'])) {
            $model->ssoConfigId = $map['SsoConfigId'];
        }

        if (isset($map['SsoConfigName'])) {
            $model->ssoConfigName = $map['SsoConfigName'];
        }

        if (isset($map['SubClaim'])) {
            $model->subClaim = $map['SubClaim'];
        }

        if (isset($map['TokenUrl'])) {
            $model->tokenUrl = $map['TokenUrl'];
        }

        if (isset($map['UserInfoUrl'])) {
            $model->userInfoUrl = $map['UserInfoUrl'];
        }

        return $model;
    }
}
