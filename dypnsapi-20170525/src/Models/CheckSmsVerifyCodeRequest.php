<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dypnsapi\V20170525\Models;

use AlibabaCloud\Dara\Model;

class CheckSmsVerifyCodeRequest extends Model
{
    /**
     * @var int
     */
    public $caseAuthPolicy;

    /**
     * @var string
     */
    public $countryCode;

    /**
     * @var string
     */
    public $outId;

    /**
     * @var string
     */
    public $phoneNumber;

    /**
     * @var string
     */
    public $schemeName;

    /**
     * @var string
     */
    public $verifyCode;
    protected $_name = [
        'caseAuthPolicy' => 'CaseAuthPolicy',
        'countryCode' => 'CountryCode',
        'outId' => 'OutId',
        'phoneNumber' => 'PhoneNumber',
        'schemeName' => 'SchemeName',
        'verifyCode' => 'VerifyCode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->caseAuthPolicy) {
            $res['CaseAuthPolicy'] = $this->caseAuthPolicy;
        }

        if (null !== $this->countryCode) {
            $res['CountryCode'] = $this->countryCode;
        }

        if (null !== $this->outId) {
            $res['OutId'] = $this->outId;
        }

        if (null !== $this->phoneNumber) {
            $res['PhoneNumber'] = $this->phoneNumber;
        }

        if (null !== $this->schemeName) {
            $res['SchemeName'] = $this->schemeName;
        }

        if (null !== $this->verifyCode) {
            $res['VerifyCode'] = $this->verifyCode;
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
        if (isset($map['CaseAuthPolicy'])) {
            $model->caseAuthPolicy = $map['CaseAuthPolicy'];
        }

        if (isset($map['CountryCode'])) {
            $model->countryCode = $map['CountryCode'];
        }

        if (isset($map['OutId'])) {
            $model->outId = $map['OutId'];
        }

        if (isset($map['PhoneNumber'])) {
            $model->phoneNumber = $map['PhoneNumber'];
        }

        if (isset($map['SchemeName'])) {
            $model->schemeName = $map['SchemeName'];
        }

        if (isset($map['VerifyCode'])) {
            $model->verifyCode = $map['VerifyCode'];
        }

        return $model;
    }
}
