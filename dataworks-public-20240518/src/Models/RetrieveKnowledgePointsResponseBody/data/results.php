<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\RetrieveKnowledgePointsResponseBody\data;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\RetrieveKnowledgePointsResponseBody\data\results\sources;

class results extends Model
{
    /**
     * @var string
     */
    public $definition;

    /**
     * @var string
     */
    public $expression;

    /**
     * @var string
     */
    public $expressionDialect;

    /**
     * @var string
     */
    public $id;

    /**
     * @var string
     */
    public $knowledgeBaseId;

    /**
     * @var mixed[]
     */
    public $semanticContext;

    /**
     * @var sources[]
     */
    public $sources;

    /**
     * @var string
     */
    public $summary;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $type;
    protected $_name = [
        'definition' => 'Definition',
        'expression' => 'Expression',
        'expressionDialect' => 'ExpressionDialect',
        'id' => 'Id',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'semanticContext' => 'SemanticContext',
        'sources' => 'Sources',
        'summary' => 'Summary',
        'title' => 'Title',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->semanticContext)) {
            Model::validateArray($this->semanticContext);
        }
        if (\is_array($this->sources)) {
            Model::validateArray($this->sources);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->definition) {
            $res['Definition'] = $this->definition;
        }

        if (null !== $this->expression) {
            $res['Expression'] = $this->expression;
        }

        if (null !== $this->expressionDialect) {
            $res['ExpressionDialect'] = $this->expressionDialect;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->semanticContext) {
            if (\is_array($this->semanticContext)) {
                $res['SemanticContext'] = [];
                foreach ($this->semanticContext as $key1 => $value1) {
                    $res['SemanticContext'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->sources) {
            if (\is_array($this->sources)) {
                $res['Sources'] = [];
                $n1 = 0;
                foreach ($this->sources as $item1) {
                    $res['Sources'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->summary) {
            $res['Summary'] = $this->summary;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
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
        if (isset($map['Definition'])) {
            $model->definition = $map['Definition'];
        }

        if (isset($map['Expression'])) {
            $model->expression = $map['Expression'];
        }

        if (isset($map['ExpressionDialect'])) {
            $model->expressionDialect = $map['ExpressionDialect'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['SemanticContext'])) {
            if (!empty($map['SemanticContext'])) {
                $model->semanticContext = [];
                foreach ($map['SemanticContext'] as $key1 => $value1) {
                    $model->semanticContext[$key1] = $value1;
                }
            }
        }

        if (isset($map['Sources'])) {
            if (!empty($map['Sources'])) {
                $model->sources = [];
                $n1 = 0;
                foreach ($map['Sources'] as $item1) {
                    $model->sources[$n1] = sources::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Summary'])) {
            $model->summary = $map['Summary'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
