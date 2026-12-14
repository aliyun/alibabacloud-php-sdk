<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Domain\V20180129\Models\RealNameContactData;

use AlibabaCloud\Dara\Model;

class realNameCredentials extends Model
{
    /**
     * @var string
     */
    public $credentialsFileContent;

    /**
     * @var string
     */
    public $credentialsFileName;

    /**
     * @var string
     */
    public $credentialsNo;

    /**
     * @var string
     */
    public $credentialsType;

    /**
     * @var string
     */
    public $realNameRole;
    protected $_name = [
        'credentialsFileContent' => 'CredentialsFileContent',
        'credentialsFileName' => 'CredentialsFileName',
        'credentialsNo' => 'CredentialsNo',
        'credentialsType' => 'CredentialsType',
        'realNameRole' => 'RealNameRole',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->credentialsFileContent) {
            $res['CredentialsFileContent'] = $this->credentialsFileContent;
        }

        if (null !== $this->credentialsFileName) {
            $res['CredentialsFileName'] = $this->credentialsFileName;
        }

        if (null !== $this->credentialsNo) {
            $res['CredentialsNo'] = $this->credentialsNo;
        }

        if (null !== $this->credentialsType) {
            $res['CredentialsType'] = $this->credentialsType;
        }

        if (null !== $this->realNameRole) {
            $res['RealNameRole'] = $this->realNameRole;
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
        if (isset($map['CredentialsFileContent'])) {
            $model->credentialsFileContent = $map['CredentialsFileContent'];
        }

        if (isset($map['CredentialsFileName'])) {
            $model->credentialsFileName = $map['CredentialsFileName'];
        }

        if (isset($map['CredentialsNo'])) {
            $model->credentialsNo = $map['CredentialsNo'];
        }

        if (isset($map['CredentialsType'])) {
            $model->credentialsType = $map['CredentialsType'];
        }

        if (isset($map['RealNameRole'])) {
            $model->realNameRole = $map['RealNameRole'];
        }

        return $model;
    }
}
