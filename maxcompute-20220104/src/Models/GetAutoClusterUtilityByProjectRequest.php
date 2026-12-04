<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetAutoClusterUtilityByProjectRequest extends Model
{
    /**
     * @var string
     */
    public $schema;

    /**
     * @var bool
     */
    public $sinceCreated;

    /**
     * @var string
     */
    public $table;
    protected $_name = [
        'schema' => 'schema',
        'sinceCreated' => 'sinceCreated',
        'table' => 'table',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->schema) {
            $res['schema'] = $this->schema;
        }

        if (null !== $this->sinceCreated) {
            $res['sinceCreated'] = $this->sinceCreated;
        }

        if (null !== $this->table) {
            $res['table'] = $this->table;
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
        if (isset($map['schema'])) {
            $model->schema = $map['schema'];
        }

        if (isset($map['sinceCreated'])) {
            $model->sinceCreated = $map['sinceCreated'];
        }

        if (isset($map['table'])) {
            $model->table = $map['table'];
        }

        return $model;
    }
}
