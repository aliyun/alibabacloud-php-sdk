<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMemoryStoreRequest;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMemoryStoreRequest\body\encryption;

class body extends Model
{
    /**
     * @var string
     */
    public $description;

    /**
     * @var encryption
     */
    public $encryption;

    /**
     * @var string
     */
    public $extractInstructions;

    /**
     * @var string
     */
    public $memoryStoreName;
    protected $_name = [
        'description' => 'description',
        'encryption' => 'encryption',
        'extractInstructions' => 'extractInstructions',
        'memoryStoreName' => 'memoryStoreName',
    ];

    public function validate()
    {
        if (null !== $this->encryption) {
            $this->encryption->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->encryption) {
            $res['encryption'] = null !== $this->encryption ? $this->encryption->toArray($noStream) : $this->encryption;
        }

        if (null !== $this->extractInstructions) {
            $res['extractInstructions'] = $this->extractInstructions;
        }

        if (null !== $this->memoryStoreName) {
            $res['memoryStoreName'] = $this->memoryStoreName;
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
        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['encryption'])) {
            $model->encryption = encryption::fromMap($map['encryption']);
        }

        if (isset($map['extractInstructions'])) {
            $model->extractInstructions = $map['extractInstructions'];
        }

        if (isset($map['memoryStoreName'])) {
            $model->memoryStoreName = $map['memoryStoreName'];
        }

        return $model;
    }
}
