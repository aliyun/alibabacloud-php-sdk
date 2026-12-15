<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sls\V20201230\Models\ListCnameResponse;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Sls\V20201230\Models\ListCnameResponse\body\certificate;

class body extends Model
{
    /**
     * @var string
     */
    public $domain;

    /**
     * @var int
     */
    public $lastModified;

    /**
     * @var string
     */
    public $status;

    /**
     * @var certificate
     */
    public $certificate;
    protected $_name = [
        'domain' => 'domain',
        'lastModified' => 'lastModified',
        'status' => 'status',
        'certificate' => 'certificate',
    ];

    public function validate()
    {
        if (null !== $this->certificate) {
            $this->certificate->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->domain) {
            $res['domain'] = $this->domain;
        }

        if (null !== $this->lastModified) {
            $res['lastModified'] = $this->lastModified;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->certificate) {
            $res['certificate'] = null !== $this->certificate ? $this->certificate->toArray($noStream) : $this->certificate;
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
        if (isset($map['domain'])) {
            $model->domain = $map['domain'];
        }

        if (isset($map['lastModified'])) {
            $model->lastModified = $map['lastModified'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['certificate'])) {
            $model->certificate = certificate::fromMap($map['certificate']);
        }

        return $model;
    }
}
