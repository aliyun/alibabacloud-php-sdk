<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\CreateKgWorkspaceRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\CreateKgWorkspaceRequest\createCommand\refEmbeddingLlm;

class createCommand extends Model
{
    /**
     * @var string
     */
    public $dbName;

    /**
     * @var string
     */
    public $description;

    /**
     * @var string
     */
    public $dsId;

    /**
     * @var string
     */
    public $dsType;

    /**
     * @var string
     */
    public $name;

    /**
     * @var refEmbeddingLlm
     */
    public $refEmbeddingLlm;
    protected $_name = [
        'dbName' => 'DbName',
        'description' => 'Description',
        'dsId' => 'DsId',
        'dsType' => 'DsType',
        'name' => 'Name',
        'refEmbeddingLlm' => 'RefEmbeddingLlm',
    ];

    public function validate()
    {
        if (null !== $this->refEmbeddingLlm) {
            $this->refEmbeddingLlm->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dbName) {
            $res['DbName'] = $this->dbName;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->dsId) {
            $res['DsId'] = $this->dsId;
        }

        if (null !== $this->dsType) {
            $res['DsType'] = $this->dsType;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->refEmbeddingLlm) {
            $res['RefEmbeddingLlm'] = null !== $this->refEmbeddingLlm ? $this->refEmbeddingLlm->toArray($noStream) : $this->refEmbeddingLlm;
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
        if (isset($map['DbName'])) {
            $model->dbName = $map['DbName'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['DsId'])) {
            $model->dsId = $map['DsId'];
        }

        if (isset($map['DsType'])) {
            $model->dsType = $map['DsType'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RefEmbeddingLlm'])) {
            $model->refEmbeddingLlm = refEmbeddingLlm::fromMap($map['RefEmbeddingLlm']);
        }

        return $model;
    }
}
