<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class FileImportUsersRequest extends Model
{
    /**
     * @var string
     */
    public $autoLockTime;

    /**
     * @var string
     */
    public $businessChannel;

    /**
     * @var string
     */
    public $filePath;

    /**
     * @var bool
     */
    public $isLocalAdmin;

    /**
     * @var string
     */
    public $ownerType;

    /**
     * @var int
     */
    public $passwordExpireDays;
    protected $_name = [
        'autoLockTime' => 'AutoLockTime',
        'businessChannel' => 'BusinessChannel',
        'filePath' => 'FilePath',
        'isLocalAdmin' => 'IsLocalAdmin',
        'ownerType' => 'OwnerType',
        'passwordExpireDays' => 'PasswordExpireDays',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->autoLockTime) {
            $res['AutoLockTime'] = $this->autoLockTime;
        }

        if (null !== $this->businessChannel) {
            $res['BusinessChannel'] = $this->businessChannel;
        }

        if (null !== $this->filePath) {
            $res['FilePath'] = $this->filePath;
        }

        if (null !== $this->isLocalAdmin) {
            $res['IsLocalAdmin'] = $this->isLocalAdmin;
        }

        if (null !== $this->ownerType) {
            $res['OwnerType'] = $this->ownerType;
        }

        if (null !== $this->passwordExpireDays) {
            $res['PasswordExpireDays'] = $this->passwordExpireDays;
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
        if (isset($map['AutoLockTime'])) {
            $model->autoLockTime = $map['AutoLockTime'];
        }

        if (isset($map['BusinessChannel'])) {
            $model->businessChannel = $map['BusinessChannel'];
        }

        if (isset($map['FilePath'])) {
            $model->filePath = $map['FilePath'];
        }

        if (isset($map['IsLocalAdmin'])) {
            $model->isLocalAdmin = $map['IsLocalAdmin'];
        }

        if (isset($map['OwnerType'])) {
            $model->ownerType = $map['OwnerType'];
        }

        if (isset($map['PasswordExpireDays'])) {
            $model->passwordExpireDays = $map['PasswordExpireDays'];
        }

        return $model;
    }
}
