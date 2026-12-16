<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\DeleteAppDatabaseRecordResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var bool
     */
    public $alreadyDeleted;

    /**
     * @var bool
     */
    public $deleted;

    /**
     * @var string
     */
    public $deletedAt;

    /**
     * @var string
     */
    public $id;

    /**
     * @var int
     */
    public $revision;
    protected $_name = [
        'alreadyDeleted' => 'AlreadyDeleted',
        'deleted' => 'Deleted',
        'deletedAt' => 'DeletedAt',
        'id' => 'Id',
        'revision' => 'Revision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->alreadyDeleted) {
            $res['AlreadyDeleted'] = $this->alreadyDeleted;
        }

        if (null !== $this->deleted) {
            $res['Deleted'] = $this->deleted;
        }

        if (null !== $this->deletedAt) {
            $res['DeletedAt'] = $this->deletedAt;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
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
        if (isset($map['AlreadyDeleted'])) {
            $model->alreadyDeleted = $map['AlreadyDeleted'];
        }

        if (isset($map['Deleted'])) {
            $model->deleted = $map['Deleted'];
        }

        if (isset($map['DeletedAt'])) {
            $model->deletedAt = $map['DeletedAt'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        return $model;
    }
}
