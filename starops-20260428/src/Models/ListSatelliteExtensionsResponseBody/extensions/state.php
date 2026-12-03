<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\state\mcp;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\state\skippedTools;
use AlibabaCloud\SDK\STAROps\V20260428\Models\ListSatelliteExtensionsResponseBody\extensions\state\tools;

class state extends Model
{
    /**
     * @var string
     */
    public $catalogAt;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var mcp
     */
    public $mcp;

    /**
     * @var skippedTools[]
     */
    public $skippedTools;

    /**
     * @var string
     */
    public $stage;

    /**
     * @var string
     */
    public $status;

    /**
     * @var tools[]
     */
    public $tools;
    protected $_name = [
        'catalogAt' => 'catalogAt',
        'errorCode' => 'errorCode',
        'errorMessage' => 'errorMessage',
        'mcp' => 'mcp',
        'skippedTools' => 'skippedTools',
        'stage' => 'stage',
        'status' => 'status',
        'tools' => 'tools',
    ];

    public function validate()
    {
        if (null !== $this->mcp) {
            $this->mcp->validate();
        }
        if (\is_array($this->skippedTools)) {
            Model::validateArray($this->skippedTools);
        }
        if (\is_array($this->tools)) {
            Model::validateArray($this->tools);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->catalogAt) {
            $res['catalogAt'] = $this->catalogAt;
        }

        if (null !== $this->errorCode) {
            $res['errorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['errorMessage'] = $this->errorMessage;
        }

        if (null !== $this->mcp) {
            $res['mcp'] = null !== $this->mcp ? $this->mcp->toArray($noStream) : $this->mcp;
        }

        if (null !== $this->skippedTools) {
            if (\is_array($this->skippedTools)) {
                $res['skippedTools'] = [];
                $n1 = 0;
                foreach ($this->skippedTools as $item1) {
                    $res['skippedTools'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->stage) {
            $res['stage'] = $this->stage;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->tools) {
            if (\is_array($this->tools)) {
                $res['tools'] = [];
                $n1 = 0;
                foreach ($this->tools as $item1) {
                    $res['tools'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['catalogAt'])) {
            $model->catalogAt = $map['catalogAt'];
        }

        if (isset($map['errorCode'])) {
            $model->errorCode = $map['errorCode'];
        }

        if (isset($map['errorMessage'])) {
            $model->errorMessage = $map['errorMessage'];
        }

        if (isset($map['mcp'])) {
            $model->mcp = mcp::fromMap($map['mcp']);
        }

        if (isset($map['skippedTools'])) {
            if (!empty($map['skippedTools'])) {
                $model->skippedTools = [];
                $n1 = 0;
                foreach ($map['skippedTools'] as $item1) {
                    $model->skippedTools[$n1] = skippedTools::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['stage'])) {
            $model->stage = $map['stage'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['tools'])) {
            if (!empty($map['tools'])) {
                $model->tools = [];
                $n1 = 0;
                foreach ($map['tools'] as $item1) {
                    $model->tools[$n1] = tools::fromMap($item1);
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
