<?php
session_start();
$keyword = $_POST['keyword'];
 $con = mysqli_connect('localhost', 'root','', 'aghsan.sql');
 $sql = "SELECT * FROM newservice where nameservice  like '".$keyword."%'";
 $result = mysqli_query($con, $sql);
while($row = mysqli_fetch_array($result)) {?>
<tr>
                    <td><?=$row["nameservice"]?></td>
                    <td><input type="checkbox" name="checkbox" value="<?php echo $row['id']; ?>" id="checkboxcustomer" class="check_all_btn"></td>
                    <td>
                      <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                              <i class="bx bx-dots-vertical-rounded"></i>
                            </button>
                            <div class="dropdown-menu" style="">
                              <a class="dropdown-item" id="myBtn1" href="edit.php?id=<?=$row['id']?>"><i class="bx bx-edit-alt me-2"></i> تعديل</a>
                              <a class="dropdown-item delete_selected" id="<?=$row['id']?>" href="javascript:void(0);"><i class="bx bx-trash me-2"></i> حذف</a>
                            </div>
                          </div>


                     </td>  
                  </tr>


<?php }
?>