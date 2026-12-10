<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ims\V20190815\Models\RemoveFingerprintFromOIDCProviderResponseBody;

use AlibabaCloud\Dara\Model;

class OIDCProvider extends Model
{
    /**
     * @var string
     */
    public $arn;

    /**
     * @var string
     */
    public $clientIds;

    /**
     * @var string
     */
    public $createDate;

    /**
     * @var string
     */
    public $customConditionClaims;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $fingerprints;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var int
     */
    public $issuanceLimitTime;

    /**
     * @var string
     */
    public $issuerUrl;

    /**
     * @var string
     */
    public $OIDCProviderName;

    /**
     * @var string
     */
    public $updateDate;
    protected $_name = [
        'arn' => 'Arn',
        'clientIds' => 'ClientIds',
        'createDate' => 'CreateDate',
        'customConditionClaims' => 'CustomConditionClaims',
        'description' => 'Description',
        'fingerprints' => 'Fingerprints',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'issuanceLimitTime' => 'IssuanceLimitTime',
        'issuerUrl' => 'IssuerUrl',
        'OIDCProviderName' => 'OIDCProviderName',
        'updateDate' => 'UpdateDate',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->arn) {
            $res['Arn'] = $this->arn;
        }

        if (null !== $this->clientIds) {
            $res['ClientIds'] = $this->clientIds;
        }

        if (null !== $this->createDate) {
            $res['CreateDate'] = $this->createDate;
        }

        if (null !== $this->customConditionClaims) {
            $res['CustomConditionClaims'] = $this->customConditionClaims;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->fingerprints) {
            $res['Fingerprints'] = $this->fingerprints;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->issuanceLimitTime) {
            $res['IssuanceLimitTime'] = $this->issuanceLimitTime;
        }

        if (null !== $this->issuerUrl) {
            $res['IssuerUrl'] = $this->issuerUrl;
        }

        if (null !== $this->OIDCProviderName) {
            $res['OIDCProviderName'] = $this->OIDCProviderName;
        }

        if (null !== $this->updateDate) {
            $res['UpdateDate'] = $this->updateDate;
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
        if (isset($map['Arn'])) {
            $model->arn = $map['Arn'];
        }

        if (isset($map['ClientIds'])) {
            $model->clientIds = $map['ClientIds'];
        }

        if (isset($map['CreateDate'])) {
            $model->createDate = $map['CreateDate'];
        }

        if (isset($map['CustomConditionClaims'])) {
            $model->customConditionClaims = $map['CustomConditionClaims'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['Fingerprints'])) {
            $model->fingerprints = $map['Fingerprints'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['IssuanceLimitTime'])) {
            $model->issuanceLimitTime = $map['IssuanceLimitTime'];
        }

        if (isset($map['IssuerUrl'])) {
            $model->issuerUrl = $map['IssuerUrl'];
        }

        if (isset($map['OIDCProviderName'])) {
            $model->OIDCProviderName = $map['OIDCProviderName'];
        }

        if (isset($map['UpdateDate'])) {
            $model->updateDate = $map['UpdateDate'];
        }

        return $model;
    }
}
