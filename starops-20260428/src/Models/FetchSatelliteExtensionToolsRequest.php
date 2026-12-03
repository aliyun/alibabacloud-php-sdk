<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\FetchSatelliteExtensionToolsRequest\mcp;

class FetchSatelliteExtensionToolsRequest extends Model
{
    /**
     * @var mcp
     */
    public $mcp;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'mcp' => 'mcp',
        'type' => 'type',
    ];

    public function validate()
    {
        if (null !== $this->mcp) {
            $this->mcp->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->mcp) {
            $res['mcp'] = null !== $this->mcp ? $this->mcp->toArray($noStream) : $this->mcp;
        }

        if (null !== $this->type) {
            $res['type'] = $this->type;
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
        if (isset($map['mcp'])) {
            $model->mcp = mcp::fromMap($map['mcp']);
        }

        if (isset($map['type'])) {
            $model->type = $map['type'];
        }

        return $model;
    }
}
