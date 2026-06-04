<?php

use app\models\Status;
use yii\bootstrap5\Html;
?>
<div class="card">
  <h5 class="card-header"><?= 'Заявка №' . $model->id . ' от ' . Yii::$app->formatter->asDatetime($model->created_at, 'php: H:i:s d.m.Y') ?></h5>
  <div class="card-body">
    <h5 class="card-title"><strong>Статус: </strong> <?= $model->status->title ?></h5>
    <p class="card-text"><strong>Курс: </strong> <?= $model->course->title ?></p>
    <p class="card-text"><strong>Дата начала: </strong> <?= $model->date_start ?></p>
    <p class="card-text"><strong>Тип оплаты: </strong> <?= $model->payType->title ?></p>

    <div>

      <?php if ($model->feedback): ?>
          <b>Отзыв: </b><?= $model->feedback->title ?>
      <?php endif ?>

    </div>
    <div class='my-1'>

      <?=  
        $model->status_id === Status::getAliasStatusedId('done') && !$model->feedback
        ? Html::a('Оставить отзыв', ['feedback', 'id' => $model->id], ['class' => 'btn btn-primary']) 
        : ''
      ?>
      
    </div>

    <a> <?= Html::a('Подробнее', ['view', 'id' => $model->id], ['class' => 'btn btn-primary']) ?></a>
  </div>
</div>