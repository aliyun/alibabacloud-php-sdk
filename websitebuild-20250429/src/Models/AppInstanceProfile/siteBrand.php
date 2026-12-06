<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\AppInstanceProfile;

use AlibabaCloud\Dara\Model;

class siteBrand extends Model
{
    /**
     * @var string
     */
    public $logoRef;

    /**
     * @var string
     */
    public $logoUrl;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $revision;
    protected $_name = [
        'logoRef' => 'LogoRef',
        'logoUrl' => 'LogoUrl',
        'name' => 'Name',
        'revision' => 'Revision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->logoRef) {
            $res['LogoRef'] = $this->logoRef;
        }

        if (null !== $this->logoUrl) {
            $res['LogoUrl'] = $this->logoUrl;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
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
        if (isset($map['LogoRef'])) {
            $model->logoRef = $map['LogoRef'];
        }

        if (isset($map['LogoUrl'])) {
            $model->logoUrl = $map['LogoUrl'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        return $model;
    }
}
