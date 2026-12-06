<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\VerifyAppInstanceLoginForPartnerResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AppLoginFlow;

class module extends Model
{
    /**
     * @var int
     */
    public $authRevision;

    /**
     * @var string
     */
    public $expiresAt;

    /**
     * @var AppLoginFlow
     */
    public $flow;

    /**
     * @var string
     */
    public $scope;

    /**
     * @var string
     */
    public $sessionRef;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'authRevision' => 'AuthRevision',
        'expiresAt' => 'ExpiresAt',
        'flow' => 'Flow',
        'scope' => 'Scope',
        'sessionRef' => 'SessionRef',
        'status' => 'Status',
    ];

    public function validate()
    {
        if (null !== $this->flow) {
            $this->flow->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->authRevision) {
            $res['AuthRevision'] = $this->authRevision;
        }

        if (null !== $this->expiresAt) {
            $res['ExpiresAt'] = $this->expiresAt;
        }

        if (null !== $this->flow) {
            $res['Flow'] = null !== $this->flow ? $this->flow->toArray($noStream) : $this->flow;
        }

        if (null !== $this->scope) {
            $res['Scope'] = $this->scope;
        }

        if (null !== $this->sessionRef) {
            $res['SessionRef'] = $this->sessionRef;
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
        if (isset($map['AuthRevision'])) {
            $model->authRevision = $map['AuthRevision'];
        }

        if (isset($map['ExpiresAt'])) {
            $model->expiresAt = $map['ExpiresAt'];
        }

        if (isset($map['Flow'])) {
            $model->flow = AppLoginFlow::fromMap($map['Flow']);
        }

        if (isset($map['Scope'])) {
            $model->scope = $map['Scope'];
        }

        if (isset($map['SessionRef'])) {
            $model->sessionRef = $map['SessionRef'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
