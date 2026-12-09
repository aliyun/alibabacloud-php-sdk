<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Foasconsole\V20211028\Models;

use AlibabaCloud\Dara\Model;

class CloneNamespacesNamespaceCloneContextRenamedMetaDataValue extends Model
{
    /**
     * @var string
     */
    public $originalName;

    /**
     * @var string
     */
    public $newName;
    protected $_name = [
        'originalName' => 'OriginalName',
        'newName' => 'NewName',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->originalName) {
            $res['OriginalName'] = $this->originalName;
        }

        if (null !== $this->newName) {
            $res['NewName'] = $this->newName;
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
        if (isset($map['OriginalName'])) {
            $model->originalName = $map['OriginalName'];
        }

        if (isset($map['NewName'])) {
            $model->newName = $map['NewName'];
        }

        return $model;
    }
}
