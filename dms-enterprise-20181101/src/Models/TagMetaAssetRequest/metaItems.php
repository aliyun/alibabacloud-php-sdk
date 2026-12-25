<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsenterprise\V20181101\Models\TagMetaAssetRequest;

use AlibabaCloud\Dara\Model;

class metaItems extends Model
{
    /**
     * @var string
     */
    public $metaId;
    protected $_name = [
        'metaId' => 'MetaId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->metaId) {
            $res['MetaId'] = $this->metaId;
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
        if (isset($map['MetaId'])) {
            $model->metaId = $map['MetaId'];
        }

        return $model;
    }
}
