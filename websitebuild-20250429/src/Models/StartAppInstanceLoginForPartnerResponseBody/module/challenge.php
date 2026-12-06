<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\StartAppInstanceLoginForPartnerResponseBody\module;

use AlibabaCloud\Dara\Model;

class challenge extends Model
{
    /**
     * @var string
     */
    public $challengeId;

    /**
     * @var int
     */
    public $expiresIn;

    /**
     * @var int
     */
    public $resendAfterSeconds;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'challengeId' => 'ChallengeId',
        'expiresIn' => 'ExpiresIn',
        'resendAfterSeconds' => 'ResendAfterSeconds',
        'type' => 'Type',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->challengeId) {
            $res['ChallengeId'] = $this->challengeId;
        }

        if (null !== $this->expiresIn) {
            $res['ExpiresIn'] = $this->expiresIn;
        }

        if (null !== $this->resendAfterSeconds) {
            $res['ResendAfterSeconds'] = $this->resendAfterSeconds;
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
        if (isset($map['ChallengeId'])) {
            $model->challengeId = $map['ChallengeId'];
        }

        if (isset($map['ExpiresIn'])) {
            $model->expiresIn = $map['ExpiresIn'];
        }

        if (isset($map['ResendAfterSeconds'])) {
            $model->resendAfterSeconds = $map['ResendAfterSeconds'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
