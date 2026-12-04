<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data\messages\blocks;
use AlibabaCloud\SDK\MaxCompute\V20220104\Models\GetConversationMessagesResponseBody\data\messages\commandSelection;

class messages extends Model
{
    /**
     * @var mixed[]
     */
    public $answerPresentation;

    /**
     * @var blocks[]
     */
    public $blocks;

    /**
     * @var commandSelection
     */
    public $commandSelection;

    /**
     * @var string
     */
    public $content;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $projectName;

    /**
     * @var string
     */
    public $role;

    /**
     * @var string
     */
    public $status;

    /**
     * @var mixed[][]
     */
    public $timeline;

    /**
     * @var string
     */
    public $turnId;

    /**
     * @var mixed[]
     */
    public $workflowResult;

    /**
     * @var int
     */
    public $workflowResultVersion;
    protected $_name = [
        'answerPresentation' => 'answerPresentation',
        'blocks' => 'blocks',
        'commandSelection' => 'commandSelection',
        'content' => 'content',
        'createdAt' => 'createdAt',
        'id' => 'id',
        'projectName' => 'projectName',
        'role' => 'role',
        'status' => 'status',
        'timeline' => 'timeline',
        'turnId' => 'turnId',
        'workflowResult' => 'workflowResult',
        'workflowResultVersion' => 'workflowResultVersion',
    ];

    public function validate()
    {
        if (\is_array($this->answerPresentation)) {
            Model::validateArray($this->answerPresentation);
        }
        if (\is_array($this->blocks)) {
            Model::validateArray($this->blocks);
        }
        if (null !== $this->commandSelection) {
            $this->commandSelection->validate();
        }
        if (\is_array($this->timeline)) {
            Model::validateArray($this->timeline);
        }
        if (\is_array($this->workflowResult)) {
            Model::validateArray($this->workflowResult);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->answerPresentation) {
            if (\is_array($this->answerPresentation)) {
                $res['answerPresentation'] = [];
                foreach ($this->answerPresentation as $key1 => $value1) {
                    $res['answerPresentation'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->blocks) {
            if (\is_array($this->blocks)) {
                $res['blocks'] = [];
                $n1 = 0;
                foreach ($this->blocks as $item1) {
                    $res['blocks'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->commandSelection) {
            $res['commandSelection'] = null !== $this->commandSelection ? $this->commandSelection->toArray($noStream) : $this->commandSelection;
        }

        if (null !== $this->content) {
            $res['content'] = $this->content;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->id) {
            $res['id'] = $this->id;
        }

        if (null !== $this->projectName) {
            $res['projectName'] = $this->projectName;
        }

        if (null !== $this->role) {
            $res['role'] = $this->role;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->timeline) {
            if (\is_array($this->timeline)) {
                $res['timeline'] = [];
                $n1 = 0;
                foreach ($this->timeline as $item1) {
                    if (\is_array($item1)) {
                        $res['timeline'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['timeline'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->turnId) {
            $res['turnId'] = $this->turnId;
        }

        if (null !== $this->workflowResult) {
            if (\is_array($this->workflowResult)) {
                $res['workflowResult'] = [];
                foreach ($this->workflowResult as $key1 => $value1) {
                    $res['workflowResult'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->workflowResultVersion) {
            $res['workflowResultVersion'] = $this->workflowResultVersion;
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
        if (isset($map['answerPresentation'])) {
            if (!empty($map['answerPresentation'])) {
                $model->answerPresentation = [];
                foreach ($map['answerPresentation'] as $key1 => $value1) {
                    $model->answerPresentation[$key1] = $value1;
                }
            }
        }

        if (isset($map['blocks'])) {
            if (!empty($map['blocks'])) {
                $model->blocks = [];
                $n1 = 0;
                foreach ($map['blocks'] as $item1) {
                    $model->blocks[$n1] = blocks::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['commandSelection'])) {
            $model->commandSelection = commandSelection::fromMap($map['commandSelection']);
        }

        if (isset($map['content'])) {
            $model->content = $map['content'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['id'])) {
            $model->id = $map['id'];
        }

        if (isset($map['projectName'])) {
            $model->projectName = $map['projectName'];
        }

        if (isset($map['role'])) {
            $model->role = $map['role'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['timeline'])) {
            if (!empty($map['timeline'])) {
                $model->timeline = [];
                $n1 = 0;
                foreach ($map['timeline'] as $item1) {
                    if (!empty($item1)) {
                        $model->timeline[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->timeline[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['turnId'])) {
            $model->turnId = $map['turnId'];
        }

        if (isset($map['workflowResult'])) {
            if (!empty($map['workflowResult'])) {
                $model->workflowResult = [];
                foreach ($map['workflowResult'] as $key1 => $value1) {
                    $model->workflowResult[$key1] = $value1;
                }
            }
        }

        if (isset($map['workflowResultVersion'])) {
            $model->workflowResultVersion = $map['workflowResultVersion'];
        }

        return $model;
    }
}
