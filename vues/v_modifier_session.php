<?php addLog('vues/v_modifier_session.php');
?>

<div class="col-10 bg-light">
    <form method="post" action="index.php?uc=modifier_session&num=modifierSession&nc=<?php echo $nc; ?>&e=1" class="form-horizontal">
        <fieldset class='row container-fluid pl-0'>
            <div class='form-group col-sm-10'>
                <label  for="nom">nom de la nouvelle session :</label>
                <input type="text" name="nom" value="<?php echo $maSession['libelle']; ?>" id="nom" class="form-control form-control-sm">
            </div>
            <div class='form-group col-sm-4 pl-4'>
                <label class="control-label " for="debutle">commence le :</label>
                <input type="text" name="debutle"  id="debutle" size="15" class="form-control input-md" value="<?php
                //$d = new DateTime('now');
                //echo $d->format('d/m/Y');
                //$d = $maSession['debut'];
                $d = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $maSession['debut']);
                echo $d->format('d/m/Y');
                ?>" pattern='^(0[1-9]|[12][0-9]|3[01])[- /.](0[1-9]|1[012])[- /.](19|20)\d\d$'
                       placeholder="jj/mm/aaaa">
                <label class="control-label " for="debuta">à :</label>
                <input type="text" name="debuta"  id="debuta" size="8" class="form-control input-md" value="<?php
                echo $d->format('H:i');
                ?>" pattern='^(2[0-3]|[01]?[0-9]):([0-5]{1}[0-9])$'
                       placeholder="hh:mm">
            </div>
            <div class='form-group offset-1 col-sm-4'>
                <label class="control-label " for="finle">fini le :</label>
                <input type="text" name="finle"  id="finle" size="15" class="form-control input-md" value="<?php
                //$d = new DateTime('now');
                //echo $d->format('d/m/Y');
                $f = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $maSession['fin']);
                echo $f->format('d/m/Y');
                ?>" pattern='^(0[1-9]|[12][0-9]|3[01])[- /.](0[1-9]|1[012])[- /.](19|20)\d\d$'
                       placeholder="jj/mm/aaaa">
                <label class="control-label" for="fina">à :</label>
                <input type="text" name="fina"  id="fina" size="8" class="form-control input-md" value="<?php
                echo $f->format('H:i');
                ?>" pattern='^(2[0-3]|[01]?[0-9]):([0-5]{1}[0-9])$'
                       placeholder="hh:mm">
            </div>
            <div class='form-group col-sm-5'>
                <input type="submit" value="Modifier session"  class="btn btn-primary">
            </div>
            </div>
        </fieldset>
    </form>
</div>

<?php