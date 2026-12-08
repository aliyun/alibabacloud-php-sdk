<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\BDRC\V20230808\Models\SubmitAgentToolResultResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\BDRC\V20230808\Models\SubmitAgentToolResultResponseBody\data\content;

class data extends Model
{
    /**
     * @var content[]
     */
    public $content;

    /**
     * @var string
     */
    public $customToolUseId;

    /**
     * @var string
     */
    public $eventId;

    /**
     * @var bool
     */
    public $isError;

    /**
     * @var string
     */
    public $modelRequestStartId;

    /**
     * @var int
     */
    public $processedTime;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'content' => 'Content',
        'customToolUseId' => 'CustomToolUseId',
        'eventId' => 'EventId',
        'isError' => 'IsError',
        'modelRequestStartId' => 'ModelRequestStartId',
        'processedTime' => 'ProcessedTime',
        'sessionId' => 'SessionId',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->content)) {
            Model::validateArray($this->content);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->content) {
            if (\is_array($this->content)) {
                $res['Content'] = [];
                $n1 = 0;
                foreach ($this->content as $item1) {
                    $res['Content'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->customToolUseId) {
            $res['CustomToolUseId'] = $this->customToolUseId;
        }

        if (null !== $this->eventId) {
            $res['EventId'] = $this->eventId;
        }

        if (null !== $this->isError) {
            $res['IsError'] = $this->isError;
        }

        if (null !== $this->modelRequestStartId) {
            $res['ModelRequestStartId'] = $this->modelRequestStartId;
        }

        if (null !== $this->processedTime) {
            $res['ProcessedTime'] = $this->processedTime;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['Content'])) {
            if (!empty($map['Content'])) {
                $model->content = [];
                $n1 = 0;
                foreach ($map['Content'] as $item1) {
                    $model->content[$n1] = content::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['CustomToolUseId'])) {
            $model->customToolUseId = $map['CustomToolUseId'];
        }

        if (isset($map['EventId'])) {
            $model->eventId = $map['EventId'];
        }

        if (isset($map['IsError'])) {
            $model->isError = $map['IsError'];
        }

        if (isset($map['ModelRequestStartId'])) {
            $model->modelRequestStartId = $map['ModelRequestStartId'];
        }

        if (isset($map['ProcessedTime'])) {
            $model->processedTime = $map['ProcessedTime'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
