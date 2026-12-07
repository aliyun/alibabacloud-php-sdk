<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Edsuser\V20210308\Models;

use AlibabaCloud\Dara\Model;

class TransferUserResourcesRequest extends Model
{
    /**
     * @var string
     */
    public $businessChannel;

    /**
     * @var string
     */
    public $sourceUser;

    /**
     * @var string
     */
    public $targetUser;
    protected $_name = [
        'businessChannel' => 'BusinessChannel',
        'sourceUser' => 'SourceUser',
        'targetUser' => 'TargetUser',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->businessChannel) {
            $res['BusinessChannel'] = $this->businessChannel;
        }

        if (null !== $this->sourceUser) {
            $res['SourceUser'] = $this->sourceUser;
        }

        if (null !== $this->targetUser) {
            $res['TargetUser'] = $this->targetUser;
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
        if (isset($map['BusinessChannel'])) {
            $model->businessChannel = $map['BusinessChannel'];
        }

        if (isset($map['SourceUser'])) {
            $model->sourceUser = $map['SourceUser'];
        }

        if (isset($map['TargetUser'])) {
            $model->targetUser = $map['TargetUser'];
        }

        return $model;
    }
}
