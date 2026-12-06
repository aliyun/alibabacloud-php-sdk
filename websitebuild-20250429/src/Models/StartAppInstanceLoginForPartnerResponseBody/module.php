<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\StartAppInstanceLoginForPartnerResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AppLoginFlow;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\StartAppInstanceLoginForPartnerResponseBody\module\challenge;

class module extends Model
{
    /**
     * @var challenge
     */
    public $challenge;

    /**
     * @var AppLoginFlow
     */
    public $flow;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'challenge' => 'Challenge',
        'flow' => 'Flow',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (null !== $this->challenge) {
            $this->challenge->validate();
        }
        if (null !== $this->flow) {
            $this->flow->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->challenge) {
            $res['Challenge'] = null !== $this->challenge ? $this->challenge->toArray($noStream) : $this->challenge;
        }

        if (null !== $this->flow) {
            $res['Flow'] = null !== $this->flow ? $this->flow->toArray($noStream) : $this->flow;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['Challenge'])) {
            $model->challenge = challenge::fromMap($map['Challenge']);
        }

        if (isset($map['Flow'])) {
            $model->flow = AppLoginFlow::fromMap($map['Flow']);
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
