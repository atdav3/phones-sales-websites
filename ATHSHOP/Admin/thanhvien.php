      <?php 
    if($_SESSION['user'] && $_SESSION['pass']){
            

 ?>
 <link rel="stylesheet" type="text/css" href="css/thanhvien.css">
 <!-- Main Content -->

            <table width="990px" id="main-content" border="0px" cellpadding="0px" cellspacing="0px">
            	<tr id="main-navbar" height="36px">
                	<td colspan="12" style='background: #4471c2'>quản lí thành viên <a href="adminstrator.php?page=themthanhvien">thêm thành viên mới (+)</a></td>
                </tr>
                <tr height="30px" id="navbar-title">
                	<td width="20%">Tên Tài khoản</td>
                    <td width="15%">Mật Khẩu</td>
                    <td width="25%">Email</td>
                    <td width="10%">Ngày Sinh</td>
                    <td width="10%">Số Điện Thoại</td>
                    <td width="15%">Ngày Đăng Kí</td>
                    <td width="15%">Xóa Thành Viên</td>
                </tr>
                <?php
										include ('MYSQL/connectmysql.php');
										$size=18;
										$pages = isset($_GET['pages']) && is_numeric($_GET['pages']) && $_GET['pages'] > 0 ? intval($_GET['pages']) : 1;
    									$start = max(0, ($pages - 1) * $size);
										if (!isset($connection)) {
											die("Lỗi kết nối MySQL");
										}
										
					                    $sql_sp="select * from sanpham  where chuyen_muc='thanh_vien' limit $start,$size";
					                    $sql_query_sp=mysqli_query($connection,$sql_sp);
					                    $sql_row_sp=mysqli_num_rows($sql_query_sp);
					                    if(!$pages || $pages<1){
					                    	header('location:index.php?pages=1&trang=1');
					                    }
					                    if($sql_row_sp>0){
					                        while ($row_sp=mysqli_fetch_array($sql_query_sp)){

										
								?>                                        
                <tr class="product-item">
                	<td class="text" style='text-align: center;'><?php echo $row_tv['tentaikhoan']; ?></td>
                    <td class="red text" style='text-align: center;'><?php echo  $row_tv['matkhau']; ?></td>
                    <td class="text" style='text-align: center;'><?php echo  $row_tv['email']; ?></td>
                    <td class="text" style='text-align: center;'><?php echo  $row_tv['ngaysinh']; ?></td>
                    <td class="sdt" style='text-align: center;'><?php echo  $row_tv['sodienthoai']; ?></td>
                    <td class="text" style='text-align: center;'><?php echo  $datex; ?></td>
                    <td class="link" style='text-align: center;'><a class="red" href="adminstrator.php?page=xoathanhvien&id_tv=<?php echo $row_tv['id_tv'];  ?>">xóa</a></td>
                </tr>  

                <?php

                    }
                }
                else{
                         echo '<script>alert("Không Có Thành viên Nào");</script>';
                    }
                ?>   








                        <?php
                        $sql="select count(*) from thanhvienishop";
                        $query=mysqli_query($connection,$sql);
                        $row=mysqli_fetch_array($query);
                        $tongsosp=$row[0];
                        $tongsotrang=ceil($tongsosp / $size);

                    ?>


                    <tr id="list-num" height="30px">
<td align="right" colspan="12">
                    <?php 
                    if($trang>1){
                            
                        ?>
                         <a style='font-size:14px;color:blue;' href="adminstrator.php?page=quanlithanhvien&trang=<?php echo $trang-1 ?>">Pre</a>
                    <?php
                        }

                    ?>


                    <?php
                        for($i=1;$i<=$tongsotrang;$i++){
                            if($i==$trang){
                                echo "<a style='color:red;font-size:14px;' href='adminstrator.php?page=quanlithanhvien&trang=$i'><b>$i</b></a>";
                            }
                            else{
                                echo "<a style='font-size:14px;color:blue;' href='adminstrator.php?page=quanlithanhvien&trang=$i'>$i</a>";
                            }
                        }

                     ?>




                    <?php 
                        if($trang<$tongsotrang){

                      ?>
                      <a style='font-size:14px;color:blue;' href="adminstrator.php?page=quanlithanhvien&trang=<?php echo $trang+1 ?>">Next</a>
                      <?php

                        }

                      ?>




</td>
                </tr>          
                
            </table>
            <!-- End Main Content -->
                    <?php
}
else{
   header('location:index.php');
}
?>